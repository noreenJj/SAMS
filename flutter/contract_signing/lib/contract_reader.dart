import 'dart:async';
import 'dart:math' as math;

import 'package:flutter/material.dart';

import 'contract_page.dart';
import 'main.dart' show tantradeBlue, tantradeGold;
import 'models.dart';
import 'page5.dart';
import 'phone_hint.dart';

/// Shortest time a page stays open before the reader can move on.
const _minSecondsPerPage = 5;

/// Opens the contract over the page, one contract page at a time.
///
/// With [mustRead], "Next" stays locked until the page has been scrolled to its
/// end and has been open for a few seconds, and the reader cannot be closed.
/// Returns true once the last page was confirmed.
Future<bool> showContractReader(BuildContext context, ContractStatus status, {required bool mustRead}) async =>
    await showDialog<bool>(
      context: context,
      barrierDismissible: false,
      barrierColor: Colors.black54,
      builder: (_) => _ContractReader(status: status, mustRead: mustRead),
    ) ??
    false;

class _ContractReader extends StatefulWidget {
  const _ContractReader({required this.status, required this.mustRead});
  final ContractStatus status;
  final bool mustRead;

  @override
  State<_ContractReader> createState() => _ContractReaderState();
}

class _ContractReaderState extends State<_ContractReader> {
  late final List<String> _pages = contractPagesFor(widget.status);
  final _scroll = ScrollController();
  final _side = ScrollController();
  final _read = <int>{};

  int _page = 0;
  bool _atEnd = false;
  bool _large = false;
  bool _finished = false;
  double? _sideWidth;
  int _secondsLeft = _minSecondsPerPage;
  Timer? _timer;

  bool get _isLast => _page == _pages.length - 1;
  bool get _unlocked => !widget.mustRead || _read.contains(_page) || (_atEnd && _secondsLeft == 0);

  @override
  void initState() {
    super.initState();
    _scroll.addListener(_checkEnd);
    _open(0);
  }

  @override
  void dispose() {
    _timer?.cancel();
    _scroll.dispose();
    _side.dispose();
    super.dispose();
  }

  void _open(int page) {
    _timer?.cancel();
    setState(() {
      _page = page;
      _atEnd = false;
      _secondsLeft = _minSecondsPerPage;
    });
    if (_scroll.hasClients) _scroll.jumpTo(0);
    if (widget.mustRead && !_read.contains(page)) {
      _timer = Timer.periodic(const Duration(seconds: 1), (t) {
        setState(() => _secondsLeft--);
        if (_secondsLeft == 0) t.cancel();
      });
    }
    // A page that fits the screen has no scrolling to wait for.
    WidgetsBinding.instance.addPostFrameCallback((_) => _checkEnd());
  }

  void _checkEnd() {
    if (!mounted || _atEnd || !_scroll.hasClients) return;
    final p = _scroll.position;
    if (p.pixels >= p.maxScrollExtent - 40) setState(() => _atEnd = true);
  }

  void _next() {
    _read.add(_page);
    if (!_isLast) return _open(_page + 1);
    setState(() => _finished = true);
    WidgetsBinding.instance.addPostFrameCallback((_) => Navigator.pop(context, true));
  }

  @override
  Widget build(BuildContext context) {
    final screen = MediaQuery.sizeOf(context);
    final phone = screen.width < 700;
    return PopScope(
      canPop: !widget.mustRead || _finished,
      child: Dialog(
        insetPadding: phone ? EdgeInsets.zero : const EdgeInsets.all(24),
        clipBehavior: Clip.antiAlias,
        backgroundColor: const Color(0xFFE9EDF4),
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(phone ? 0 : 16)),
        child: SizedBox(
          width: phone ? screen.width : 880,
          height: screen.height,
          child: Column(
            children: [
              _header(phone),
              if (widget.mustRead && isComputer) PhoneHint(url: widget.status.appUrl, compact: true),
              _progress(),
              Expanded(child: _pageView(phone)),
              _footer(phone),
            ],
          ),
        ),
      ),
    );
  }

  Widget _header(bool phone) => Container(
    color: tantradeBlue,
    padding: EdgeInsets.fromLTRB(phone ? 16 : 24, 14, 8, 14),
    child: Row(
      children: [
        Expanded(
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text(
                widget.mustRead
                    ? (phone ? 'Read before you sign' : 'Read the contract before you sign')
                    : 'Exhibitor contract',
                style: TextStyle(color: Colors.white, fontSize: phone ? 17 : 20, fontWeight: FontWeight.w700),
              ),
              const SizedBox(height: 2),
              Text(
                widget.status.company.name,
                maxLines: 1,
                overflow: TextOverflow.ellipsis,
                style: const TextStyle(color: Colors.white70),
              ),
            ],
          ),
        ),
        if (phone)
          IconButton(
            tooltip: _large ? 'Smaller text' : 'Larger text',
            onPressed: () => setState(() {
              _large = !_large;
              _atEnd = false;
              WidgetsBinding.instance.addPostFrameCallback((_) => _checkEnd());
            }),
            icon: Icon(_large ? Icons.zoom_out : Icons.zoom_in, color: Colors.white),
          ),
        if (!widget.mustRead)
          IconButton(
            tooltip: 'Close',
            onPressed: () => Navigator.pop(context, false),
            icon: const Icon(Icons.close, color: Colors.white),
          ),
      ],
    ),
  );

  Widget _progress() => Container(
    color: Colors.white,
    padding: const EdgeInsets.symmetric(horizontal: 24, vertical: 10),
    child: Row(
      children: [
        for (var i = 0; i < _pages.length; i++) ...[
          if (i > 0) const SizedBox(width: 6),
          Expanded(
            child: AnimatedContainer(
              duration: const Duration(milliseconds: 250),
              height: 6,
              decoration: BoxDecoration(
                color: i < _page ? tantradeBlue : (i == _page ? tantradeGold : const Color(0xFFD9DEE8)),
                borderRadius: BorderRadius.circular(3),
              ),
            ),
          ),
        ],
        const SizedBox(width: 14),
        Text('Page ${_page + 1} of ${_pages.length}', style: const TextStyle(fontWeight: FontWeight.w600)),
      ],
    ),
  );

  Widget _pageView(bool phone) => LayoutBuilder(
    builder: (context, box) {
      final margin = phone ? 8.0 : 24.0;
      // On a phone the page is wider than the screen and starts at the text,
      // so the scan's empty margins do not make the text smaller.
      final width = (box.maxWidth - margin * 2) * (!phone ? 1 : (_large ? 2 : 1.27));
      if (phone) {
        WidgetsBinding.instance.addPostFrameCallback((_) {
          if (_side.hasClients && _sideWidth != width) {
            _sideWidth = width;
            _side.jumpTo(math.min(width * 0.107, _side.position.maxScrollExtent));
          }
        });
      }
      return Scrollbar(
        controller: _scroll,
        thumbVisibility: true,
        child: SingleChildScrollView(
          controller: _scroll,
          padding: EdgeInsets.all(margin),
          child: SingleChildScrollView(
            controller: _side,
            scrollDirection: Axis.horizontal,
            child: Container(
              width: math.max(width, 0),
              decoration: const BoxDecoration(
                color: Colors.white,
                boxShadow: [BoxShadow(color: Color(0x1F000000), blurRadius: 10, offset: Offset(0, 2))],
              ),
              child: AspectRatio(
                aspectRatio: 2480 / 3508,
                child: ContractPage(
                  key: ValueKey(_page),
                  asset: _pages[_page],
                  marks: marksForPage(widget.status, _page + 1),
                ),
              ),
            ),
          ),
        ),
      );
    },
  );

  Widget _footer(bool phone) {
    final hint = !widget.mustRead || _unlocked
        ? null
        : !_atEnd
        ? 'Scroll down to the end of this page'
        : 'You can continue in $_secondsLeft s';
    final next = FilledButton.icon(
      onPressed: _unlocked ? _next : null,
      style: FilledButton.styleFrom(padding: const EdgeInsets.symmetric(horizontal: 22, vertical: 18)),
      iconAlignment: IconAlignment.end,
      icon: Icon(_isLast ? Icons.check : Icons.arrow_forward),
      label: Text(!_isLast ? 'Next page' : (widget.mustRead ? 'I have read the contract' : 'Done')),
    );
    final hintView = hint == null
        ? const SizedBox.shrink()
        : Row(
            mainAxisAlignment: MainAxisAlignment.center,
            mainAxisSize: MainAxisSize.min,
            children: [
              Icon(_atEnd ? Icons.hourglass_bottom : Icons.keyboard_double_arrow_down, size: 18, color: tantradeBlue),
              const SizedBox(width: 6),
              Flexible(
                child: Text(hint, style: const TextStyle(color: tantradeBlue)),
              ),
            ],
          );
    return Container(
      decoration: const BoxDecoration(
        color: Colors.white,
        border: Border(top: BorderSide(color: Color(0xFFD9DEE8))),
      ),
      padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
      child: Column(
        mainAxisSize: MainAxisSize.min,
        children: [
          if (phone && hint != null) Padding(padding: const EdgeInsets.only(bottom: 10), child: hintView),
          Row(
            children: [
              TextButton.icon(
                onPressed: _page == 0 ? null : () => _open(_page - 1),
                icon: const Icon(Icons.arrow_back),
                label: const Text('Back'),
              ),
              Expanded(child: phone ? const SizedBox.shrink() : Center(child: hintView)),
              next,
            ],
          ),
        ],
      ),
    );
  }
}
