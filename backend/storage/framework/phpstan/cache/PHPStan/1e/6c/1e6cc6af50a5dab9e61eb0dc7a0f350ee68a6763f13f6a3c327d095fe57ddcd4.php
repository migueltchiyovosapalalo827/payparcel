<?php declare(strict_types = 1);

// ftm-/home/miguelsapalo/payparcel/backend/app/Domain/Ledger/Actions/RecordRefundInLedger.php
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v6-2.3.3',
   'data' => 
  array (
    0 => 
    array (
      '0dff661a30006ad65c0dcf15ed0349fe' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Domain\\Ledger\\Actions',
         'uses' => 
        array (
          'ledgerentrydata' => 'App\\Domain\\Ledger\\DTOs\\LedgerEntryData',
          'accountownertype' => 'App\\Domain\\Ledger\\Enums\\AccountOwnerType',
          'accounttype' => 'App\\Domain\\Ledger\\Enums\\AccountType',
          'entrydirection' => 'App\\Domain\\Ledger\\Enums\\EntryDirection',
          'ledgertransactiontype' => 'App\\Domain\\Ledger\\Enums\\LedgerTransactionType',
          'ledgertransaction' => 'App\\Domain\\Ledger\\Models\\LedgerTransaction',
          'refund' => 'App\\Domain\\Refunds\\Models\\Refund',
          'businessruleexception' => 'App\\Domain\\Shared\\Exceptions\\BusinessRuleException',
        ),
         'className' => 'App\\Domain\\Ledger\\Actions\\RecordRefundInLedger',
         'functionName' => NULL,
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      'e4da6c0110b4911ce8a76f20dfbfecc1' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Domain\\Ledger\\Actions',
         'uses' => 
        array (
          'ledgerentrydata' => 'App\\Domain\\Ledger\\DTOs\\LedgerEntryData',
          'accountownertype' => 'App\\Domain\\Ledger\\Enums\\AccountOwnerType',
          'accounttype' => 'App\\Domain\\Ledger\\Enums\\AccountType',
          'entrydirection' => 'App\\Domain\\Ledger\\Enums\\EntryDirection',
          'ledgertransactiontype' => 'App\\Domain\\Ledger\\Enums\\LedgerTransactionType',
          'ledgertransaction' => 'App\\Domain\\Ledger\\Models\\LedgerTransaction',
          'refund' => 'App\\Domain\\Refunds\\Models\\Refund',
          'businessruleexception' => 'App\\Domain\\Shared\\Exceptions\\BusinessRuleException',
        ),
         'className' => 'App\\Domain\\Ledger\\Actions\\RecordRefundInLedger',
         'functionName' => '__construct',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'App\\Domain\\Ledger\\Actions',
           'uses' => 
          array (
            'ledgerentrydata' => 'App\\Domain\\Ledger\\DTOs\\LedgerEntryData',
            'accountownertype' => 'App\\Domain\\Ledger\\Enums\\AccountOwnerType',
            'accounttype' => 'App\\Domain\\Ledger\\Enums\\AccountType',
            'entrydirection' => 'App\\Domain\\Ledger\\Enums\\EntryDirection',
            'ledgertransactiontype' => 'App\\Domain\\Ledger\\Enums\\LedgerTransactionType',
            'ledgertransaction' => 'App\\Domain\\Ledger\\Models\\LedgerTransaction',
            'refund' => 'App\\Domain\\Refunds\\Models\\Refund',
            'businessruleexception' => 'App\\Domain\\Shared\\Exceptions\\BusinessRuleException',
          ),
           'className' => 'App\\Domain\\Ledger\\Actions\\RecordRefundInLedger',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => NULL,
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      '6b3db15c99b82b6e7871e708bef07981' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Domain\\Ledger\\Actions',
         'uses' => 
        array (
          'ledgerentrydata' => 'App\\Domain\\Ledger\\DTOs\\LedgerEntryData',
          'accountownertype' => 'App\\Domain\\Ledger\\Enums\\AccountOwnerType',
          'accounttype' => 'App\\Domain\\Ledger\\Enums\\AccountType',
          'entrydirection' => 'App\\Domain\\Ledger\\Enums\\EntryDirection',
          'ledgertransactiontype' => 'App\\Domain\\Ledger\\Enums\\LedgerTransactionType',
          'ledgertransaction' => 'App\\Domain\\Ledger\\Models\\LedgerTransaction',
          'refund' => 'App\\Domain\\Refunds\\Models\\Refund',
          'businessruleexception' => 'App\\Domain\\Shared\\Exceptions\\BusinessRuleException',
        ),
         'className' => 'App\\Domain\\Ledger\\Actions\\RecordRefundInLedger',
         'functionName' => 'handle',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'App\\Domain\\Ledger\\Actions',
           'uses' => 
          array (
            'ledgerentrydata' => 'App\\Domain\\Ledger\\DTOs\\LedgerEntryData',
            'accountownertype' => 'App\\Domain\\Ledger\\Enums\\AccountOwnerType',
            'accounttype' => 'App\\Domain\\Ledger\\Enums\\AccountType',
            'entrydirection' => 'App\\Domain\\Ledger\\Enums\\EntryDirection',
            'ledgertransactiontype' => 'App\\Domain\\Ledger\\Enums\\LedgerTransactionType',
            'ledgertransaction' => 'App\\Domain\\Ledger\\Models\\LedgerTransaction',
            'refund' => 'App\\Domain\\Refunds\\Models\\Refund',
            'businessruleexception' => 'App\\Domain\\Shared\\Exceptions\\BusinessRuleException',
          ),
           'className' => 'App\\Domain\\Ledger\\Actions\\RecordRefundInLedger',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => NULL,
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
    ),
    1 => 
    array (
      '/home/miguelsapalo/payparcel/backend/app/Domain/Ledger/Actions/RecordRefundInLedger.php' => 'aa41330eaa1e80d60bdc7745b8a4ef431709679f88cd311d79485f220c28f637',
    ),
  ),
));