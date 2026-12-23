/// Data returned by SAMS for one exhibitor's contract.
class ContractStatus {
  ContractStatus({
    required this.registrationId,
    required this.company,
    required this.payment,
    required this.signatures,
    required this.isComplete,
    required this.appUrl,
    required this.organiser,
  });

  final String registrationId;
  final Company company;

  /// Null when SAMS found no invoice with a control number.
  final Payment? payment;
  final List<Signature> signatures;

  final bool isComplete;

  /// Link to this contract inside SAMS, used for the QR code.
  final String appUrl;

  /// The Director General written onto page 5, from board_signing. Null for
  /// older contracts, which keep the original scanned page (Dr. Latifa).
  final Organiser? organiser;

  bool get isPaid => payment?.isPaid ?? false;

  /// Who still has to sign. The two may sign in any order.
  List<String> get unsigned => [
        for (final type in ['exhibitor', 'witness'])
          if (signatureOf(type) == null) type,
      ];

  bool get canSign => isPaid && !isComplete;

  Signature? signatureOf(String type) {
    for (final s in signatures) {
      if (s.signerType == type) return s;
    }
    return null;
  }

  factory ContractStatus.fromJson(Map<String, dynamic> j) => ContractStatus(
        registrationId: '${j['registration_id'] ?? ''}',
        company: Company.fromJson(_map(j['company'])),
        payment: j['payment'] == null ? null : Payment.fromJson(_map(j['payment'])),
        signatures: [
          for (final s in (j['signatures'] as List? ?? const []))
            Signature.fromJson(_map(s)),
        ],
        isComplete: j['is_complete'] == true,
        appUrl: '${j['app_url'] ?? ''}',
        organiser: j['organiser'] == null ? null : Organiser.fromJson(_map(j['organiser'])),
      );
}

class Organiser {
  Organiser({required this.name, required this.title, required this.signatureUrl});

  final String name;
  final String title;
  final String signatureUrl;

  factory Organiser.fromJson(Map<String, dynamic> j) => Organiser(
        name: _str(j['name']),
        title: _str(j['title']),
        signatureUrl: _str(j['signature_url']),
      );
}

class Company {
  Company({required this.name, required this.address, required this.email, required this.phone});

  final String name;
  final String address;
  final String email;
  final String phone;

  factory Company.fromJson(Map<String, dynamic> j) => Company(
        name: _str(j['name']),
        address: _str(j['address']),
        email: _str(j['email']),
        phone: _str(j['phone']),
      );
}

class Payment {
  Payment({
    required this.isPaid,
    required this.controlNumber,
    required this.totalAmount,
    required this.amountPaid,
    required this.balance,
    required this.currency,
  });

  final bool isPaid;
  final String controlNumber;
  final double totalAmount;
  final double amountPaid;
  final double balance;
  final String currency;

  factory Payment.fromJson(Map<String, dynamic> j) => Payment(
        isPaid: j['is_paid'] == true,
        controlNumber: _str(j['control_number']),
        totalAmount: _num(j['total_amount']),
        amountPaid: _num(j['amount_paid']),
        balance: _num(j['balance']),
        currency: _str(j['currency']).isEmpty ? 'TZS' : _str(j['currency']),
      );
}

class Signature {
  Signature({
    required this.id,
    required this.signerType,
    required this.fullName,
    required this.qualification,
    required this.address,
    required this.signedAt,
    required this.imageUrl,
  });

  final int id;
  final String signerType;
  final String fullName;
  final String qualification;
  final String address;
  final DateTime? signedAt;
  final String imageUrl;

  String get roleLabel => signerType == 'witness' ? 'Witness' : 'Exhibitor';

  factory Signature.fromJson(Map<String, dynamic> j) => Signature(
        id: (j['id'] as num?)?.toInt() ?? 0,
        signerType: _str(j['signer_type']),
        fullName: _str(j['full_name']),
        qualification: _str(j['qualification']),
        address: _str(j['address']),
        signedAt: DateTime.tryParse(_str(j['signed_at'])),
        imageUrl: _str(j['image_url']),
      );
}

Map<String, dynamic> _map(Object? v) =>
    v is Map ? v.map((k, val) => MapEntry('$k', val)) : <String, dynamic>{};

String _str(Object? v) => v == null ? '' : '$v'.trim();

double _num(Object? v) => v is num ? v.toDouble() : double.tryParse('${v ?? ''}') ?? 0;
