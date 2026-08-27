<?php declare(strict_types = 1);

// odsl-/home/miguelsapalo/payparcel/backend/app/Domain/Ledger/Actions/ReconcileLedger.php-PHPStan\BetterReflection\Reflection\ReflectionClass-App\Domain\Ledger\Actions\ReconcileLedger
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.3-8.4.24-d8b722bc6b0b01243d8ab5e783a73cc5bfd30e7e90f635aaeb4d59aa2123d281',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'App\\Domain\\Ledger\\Actions\\ReconcileLedger',
        'filename' => '/home/miguelsapalo/payparcel/backend/app/Domain/Ledger/Actions/ReconcileLedger.php',
      ),
    ),
    'namespace' => 'App\\Domain\\Ledger\\Actions',
    'name' => 'App\\Domain\\Ledger\\Actions\\ReconcileLedger',
    'shortName' => 'ReconcileLedger',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 65568,
    'docComment' => NULL,
    'attributes' => 
    array (
    ),
    'startLine' => 15,
    'endLine' => 127,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => NULL,
    'implementsClassNames' => 
    array (
    ),
    'traitClassNames' => 
    array (
    ),
    'immediateConstants' => 
    array (
    ),
    'immediateProperties' => 
    array (
    ),
    'immediateMethods' => 
    array (
      'handle' => 
      array (
        'name' => 'handle',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'array',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @return array{
 *     balanced: bool,
 *     captured_payments_missing_ledger: list<array{uuid: string, amount: int}>,
 *     unbalanced_transactions: list<array{uuid: string, debits: int, credits: int}>,
 *     installment_payment_mismatches: list<array{order_reference: string, installments_paid: int, payments_captured: int}>
 * }
 */',
        'startLine' => 25,
        'endLine' => 37,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Domain\\Ledger\\Actions',
        'declaringClassName' => 'App\\Domain\\Ledger\\Actions\\ReconcileLedger',
        'implementingClassName' => 'App\\Domain\\Ledger\\Actions\\ReconcileLedger',
        'currentClassName' => 'App\\Domain\\Ledger\\Actions\\ReconcileLedger',
        'aliasName' => NULL,
      ),
      'capturedPaymentsMissingLedger' => 
      array (
        'name' => 'capturedPaymentsMissingLedger',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'array',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @return list<array{uuid: string, amount: int}>
 */',
        'startLine' => 42,
        'endLine' => 67,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'App\\Domain\\Ledger\\Actions',
        'declaringClassName' => 'App\\Domain\\Ledger\\Actions\\ReconcileLedger',
        'implementingClassName' => 'App\\Domain\\Ledger\\Actions\\ReconcileLedger',
        'currentClassName' => 'App\\Domain\\Ledger\\Actions\\ReconcileLedger',
        'aliasName' => NULL,
      ),
      'unbalancedTransactions' => 
      array (
        'name' => 'unbalancedTransactions',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'array',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @return list<array{uuid: string, debits: int, credits: int}>
 */',
        'startLine' => 72,
        'endLine' => 94,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'App\\Domain\\Ledger\\Actions',
        'declaringClassName' => 'App\\Domain\\Ledger\\Actions\\ReconcileLedger',
        'implementingClassName' => 'App\\Domain\\Ledger\\Actions\\ReconcileLedger',
        'currentClassName' => 'App\\Domain\\Ledger\\Actions\\ReconcileLedger',
        'aliasName' => NULL,
      ),
      'installmentPaymentMismatches' => 
      array (
        'name' => 'installmentPaymentMismatches',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'array',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @return list<array{order_reference: string, installments_paid: int, payments_captured: int}>
 */',
        'startLine' => 99,
        'endLine' => 126,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'App\\Domain\\Ledger\\Actions',
        'declaringClassName' => 'App\\Domain\\Ledger\\Actions\\ReconcileLedger',
        'implementingClassName' => 'App\\Domain\\Ledger\\Actions\\ReconcileLedger',
        'currentClassName' => 'App\\Domain\\Ledger\\Actions\\ReconcileLedger',
        'aliasName' => NULL,
      ),
    ),
    'traitsData' => 
    array (
      'aliases' => 
      array (
      ),
      'modifiers' => 
      array (
      ),
      'precedences' => 
      array (
      ),
      'hashes' => 
      array (
      ),
    ),
  ),
));