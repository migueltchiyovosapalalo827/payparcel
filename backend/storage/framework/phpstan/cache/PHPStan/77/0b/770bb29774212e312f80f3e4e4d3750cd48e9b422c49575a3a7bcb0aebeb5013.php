<?php declare(strict_types = 1);

// odsl-/home/miguelsapalo/payparcel/backend/app/Domain/Ledger/Actions/RecordPaymentCapturedInLedger.php-PHPStan\BetterReflection\Reflection\ReflectionClass-App\Domain\Ledger\Actions\RecordPaymentCapturedInLedger
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.3-8.4.24-94bc67939de11db008c72d10e85262591ec609777e65fa1f9f409858ddc1f6c7',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'App\\Domain\\Ledger\\Actions\\RecordPaymentCapturedInLedger',
        'filename' => '/home/miguelsapalo/payparcel/backend/app/Domain/Ledger/Actions/RecordPaymentCapturedInLedger.php',
      ),
    ),
    'namespace' => 'App\\Domain\\Ledger\\Actions',
    'name' => 'App\\Domain\\Ledger\\Actions\\RecordPaymentCapturedInLedger',
    'shortName' => 'RecordPaymentCapturedInLedger',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 65568,
    'docComment' => '/**
 * Prestação paga (doc 05 §5.2): débito na clearing da plataforma,
 * crédito no receivable do cliente.
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 20,
    'endLine' => 54,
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
      'ensureAccount' => 
      array (
        'declaringClassName' => 'App\\Domain\\Ledger\\Actions\\RecordPaymentCapturedInLedger',
        'implementingClassName' => 'App\\Domain\\Ledger\\Actions\\RecordPaymentCapturedInLedger',
        'name' => 'ensureAccount',
        'modifiers' => 4,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'App\\Domain\\Ledger\\Actions\\EnsureAccount',
            'isIdentifier' => false,
          ),
        ),
        'default' => NULL,
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 23,
        'endLine' => 23,
        'startColumn' => 9,
        'endColumn' => 44,
        'isPromoted' => true,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'postLedgerTransaction' => 
      array (
        'declaringClassName' => 'App\\Domain\\Ledger\\Actions\\RecordPaymentCapturedInLedger',
        'implementingClassName' => 'App\\Domain\\Ledger\\Actions\\RecordPaymentCapturedInLedger',
        'name' => 'postLedgerTransaction',
        'modifiers' => 4,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'App\\Domain\\Ledger\\Actions\\PostLedgerTransaction',
            'isIdentifier' => false,
          ),
        ),
        'default' => NULL,
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 24,
        'endLine' => 24,
        'startColumn' => 9,
        'endColumn' => 60,
        'isPromoted' => true,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'recordSaleInLedger' => 
      array (
        'declaringClassName' => 'App\\Domain\\Ledger\\Actions\\RecordPaymentCapturedInLedger',
        'implementingClassName' => 'App\\Domain\\Ledger\\Actions\\RecordPaymentCapturedInLedger',
        'name' => 'recordSaleInLedger',
        'modifiers' => 4,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'App\\Domain\\Ledger\\Actions\\RecordSaleInLedger',
            'isIdentifier' => false,
          ),
        ),
        'default' => NULL,
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 25,
        'endLine' => 25,
        'startColumn' => 9,
        'endColumn' => 54,
        'isPromoted' => true,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
    ),
    'immediateMethods' => 
    array (
      '__construct' => 
      array (
        'name' => '__construct',
        'parameters' => 
        array (
          'ensureAccount' => 
          array (
            'name' => 'ensureAccount',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'App\\Domain\\Ledger\\Actions\\EnsureAccount',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => true,
            'attributes' => 
            array (
            ),
            'startLine' => 23,
            'endLine' => 23,
            'startColumn' => 9,
            'endColumn' => 44,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'postLedgerTransaction' => 
          array (
            'name' => 'postLedgerTransaction',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'App\\Domain\\Ledger\\Actions\\PostLedgerTransaction',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => true,
            'attributes' => 
            array (
            ),
            'startLine' => 24,
            'endLine' => 24,
            'startColumn' => 9,
            'endColumn' => 60,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
          'recordSaleInLedger' => 
          array (
            'name' => 'recordSaleInLedger',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'App\\Domain\\Ledger\\Actions\\RecordSaleInLedger',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => true,
            'attributes' => 
            array (
            ),
            'startLine' => 25,
            'endLine' => 25,
            'startColumn' => 9,
            'endColumn' => 54,
            'parameterIndex' => 2,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 22,
        'endLine' => 26,
        'startColumn' => 5,
        'endColumn' => 8,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Domain\\Ledger\\Actions',
        'declaringClassName' => 'App\\Domain\\Ledger\\Actions\\RecordPaymentCapturedInLedger',
        'implementingClassName' => 'App\\Domain\\Ledger\\Actions\\RecordPaymentCapturedInLedger',
        'currentClassName' => 'App\\Domain\\Ledger\\Actions\\RecordPaymentCapturedInLedger',
        'aliasName' => NULL,
      ),
      'handle' => 
      array (
        'name' => 'handle',
        'parameters' => 
        array (
          'payment' => 
          array (
            'name' => 'payment',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'App\\Domain\\Payments\\Models\\Payment',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 28,
            'endLine' => 28,
            'startColumn' => 28,
            'endColumn' => 43,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'App\\Domain\\Ledger\\Models\\LedgerTransaction',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 28,
        'endLine' => 53,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => true,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Domain\\Ledger\\Actions',
        'declaringClassName' => 'App\\Domain\\Ledger\\Actions\\RecordPaymentCapturedInLedger',
        'implementingClassName' => 'App\\Domain\\Ledger\\Actions\\RecordPaymentCapturedInLedger',
        'currentClassName' => 'App\\Domain\\Ledger\\Actions\\RecordPaymentCapturedInLedger',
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