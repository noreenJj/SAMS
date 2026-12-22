import 'dart:convert';
import 'dart:typed_data';

import 'package:http/http.dart' as http;
import 'package:web/web.dart' as web;

import 'models.dart';

class ApiException implements Exception {
  ApiException(this.message);
  final String message;

  @override
  String toString() => message;
}

/// Talks to SAMS. There is no API key: the app is opened from SAMS on the
/// same site, so the browser sends the user's SAMS login cookie and SAMS
/// decides whether this user may see or sign this contract.
class ContractApi {
  ContractApi(this.base);

  /// SAMS root, e.g. https://tradefair.go.tz/
  final Uri base;

  /// Build-time override for local development:
  /// flutter build web --dart-define=SAMS_URL=http://localhost:8000/
  factory ContractApi.fromEnvironment() {
    const override = String.fromEnvironment('SAMS_URL');
    final base = override.isNotEmpty
        ? Uri.parse(override)
        : Uri.base.replace(path: '/', query: null, fragment: null);
    return ContractApi(base);
  }

  Uri _url(String path, [Map<String, String>? query]) =>
      base.resolve(path).replace(queryParameters: query);

  Map<String, String> get _headers {
    final headers = {
      'Accept': 'application/json',
      'X-Requested-With': 'XMLHttpRequest',
    };
    final token = _xsrfToken();
    if (token != null) headers['X-XSRF-TOKEN'] = token;
    return headers;
  }

  /// Laravel puts its CSRF token in the XSRF-TOKEN cookie; posting it back in
  /// the X-XSRF-TOKEN header lets the signature upload pass CSRF checks.
  static String? _xsrfToken() {
    for (final part in web.document.cookie.split(';')) {
      final cookie = part.trim();
      if (cookie.startsWith('XSRF-TOKEN=')) {
        return Uri.decodeComponent(cookie.substring('XSRF-TOKEN='.length));
      }
    }
    return null;
  }

  Future<ContractStatus> status(String registrationId) async {
    final res = await _send(() => http.get(
          _url('contract-api/status', {'registrationID': registrationId}),
          headers: _headers,
        ));
    return ContractStatus.fromJson(_decode(res));
  }

  Future<ContractStatus> sign({
    required String registrationId,
    required String signerType,
    required String firstName,
    required String middleName,
    required String lastName,
    required String qualification,
    required String address,
    required Uint8List signaturePng,
  }) async {
    final req = http.MultipartRequest('POST', _url('contract-api/sign'))
      ..headers.addAll(_headers)
      ..fields.addAll({
        'registration_id': registrationId,
        'signer_type': signerType,
        'first_name': firstName,
        'middle_name': middleName,
        'last_name': lastName,
        'qualification': qualification,
        'address': address,
      })
      ..files.add(http.MultipartFile.fromBytes(
        'signature_image',
        signaturePng,
        filename: 'signature.png',
      ));
    final res = await _send(() async => http.Response.fromStream(await req.send()));
    return ContractStatus.fromJson(_decode(res));
  }

  /// Signature images for the PDF. Returns null if one cannot be loaded.
  Future<Uint8List?> image(String url) async {
    if (url.isEmpty) return null;
    try {
      final res = await http.get(base.resolve(url), headers: _headers);
      return res.statusCode == 200 ? res.bodyBytes : null;
    } catch (_) {
      return null;
    }
  }

  Future<http.Response> _send(Future<http.Response> Function() call) async {
    try {
      return await call();
    } catch (_) {
      throw ApiException('Cannot reach SAMS. Check your internet connection and try again.');
    }
  }

  Map<String, dynamic> _decode(http.Response res) {
    Map<String, dynamic>? body;
    try {
      final decoded = jsonDecode(res.body);
      if (decoded is Map<String, dynamic>) body = decoded;
    } catch (_) {}

    final message = body?['message'] as String?;
    switch (res.statusCode) {
      case 200:
        if (body != null) return body;
        // A login page instead of JSON means the SAMS session has ended.
        throw ApiException('Your SAMS session has ended. Please log in again.');
      case 401:
      case 419:
        throw ApiException('Your SAMS session has ended. Please log in again.');
      case 403:
        throw ApiException(message ?? 'You are not allowed to open this contract.');
      case 404:
        throw ApiException(message ?? 'No company was found for this registration number.');
      case 422:
        final errors = body?['errors'];
        if (errors is Map && errors.isNotEmpty) {
          final first = errors.values.first;
          throw ApiException(first is List && first.isNotEmpty ? '${first.first}' : '$first');
        }
        throw ApiException(message ?? 'Please check the form and try again.');
      default:
        throw ApiException(message ?? 'SAMS returned an error (${res.statusCode}). Please try again.');
    }
  }
}
