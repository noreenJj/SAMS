import 'package:flutter/material.dart';

import 'api.dart';
import 'contract_screen.dart';

const tantradeBlue = Color(0xFF0B3A75);
const tantradeGold = Color(0xFFC9A227);

void main() {
  runApp(const ContractSigningApp());
}

class ContractSigningApp extends StatelessWidget {
  const ContractSigningApp({super.key});

  @override
  Widget build(BuildContext context) {
    // SAMS opens the app as .../index.html?registrationID=<TSRN>
    final params = Uri.base.queryParameters;
    final registrationId = (params['registrationID'] ?? params['registrationId'] ?? '').trim();

    return MaterialApp(
      title: 'DITF Contract Signing',
      debugShowCheckedModeBanner: false,
      theme: ThemeData(
        colorScheme: ColorScheme.fromSeed(seedColor: tantradeBlue, primary: tantradeBlue),
        scaffoldBackgroundColor: const Color(0xFFF3F5F9),
        inputDecorationTheme: const InputDecorationTheme(
          border: OutlineInputBorder(),
          filled: true,
          fillColor: Colors.white,
        ),
      ),
      home: registrationId.isEmpty
          ? const _MissingRegistration()
          : ContractScreen(registrationId: registrationId, api: ContractApi.fromEnvironment()),
    );
  }
}

class _MissingRegistration extends StatelessWidget {
  const _MissingRegistration();

  @override
  Widget build(BuildContext context) => const Scaffold(
        body: Center(
          child: Padding(
            padding: EdgeInsets.all(24),
            child: Text(
              'Registration ID is required to continue.\nOpen your contract from SAMS.',
              textAlign: TextAlign.center,
              style: TextStyle(fontSize: 16),
            ),
          ),
        ),
      );
}
