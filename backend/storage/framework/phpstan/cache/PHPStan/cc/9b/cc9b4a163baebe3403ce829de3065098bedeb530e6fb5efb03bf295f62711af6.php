<?php declare(strict_types = 1);

// odsl-/home/miguelsapalo/payparcel/backend/app/Domain/Ledger/Listeners/RecordPaymentCapturedInLedgerListener.php-PHPStan\BetterReflection\Reflection\ReflectionClass-App\Domain\Ledger\Listeners\RecordPaymentCapturedInLedgerListener
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.3-8.4.24-426c2ccd5c5dd6ac9f9766ca5decaeef8a072bc3713d6b3847794e4bf2ffb321',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'App\\Domain\\Ledger\\Listeners\\RecordPaymentCapturedInLedgerListener',
        'filename' => '/home/miguelsapalo/payparcel/backend/app/Domain/Ledger/Listeners/RecordPaymentCapturedInLedgerListener.php',
      ),
    ),
    'namespace' => 'App\\Domain\\Ledger\\Listeners',
    'name' => 'App\\Domain\\Ledger\\Listeners\\RecordPaymentCapturedInLedgerListener',
    'shortName' => 'RecordPaymentCapturedInLedgerListener',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 65568,
    'docComment' => NULL,
    'attributes' => 
    array (
    ),
    'startLine' => 10,
    'endLine' => 20,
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
      'recordPaymentCapturedInLedger' => 
      array (
        'declaringClassName' => 'App\\Domain\\Ledger\\Listeners\\RecordPaymentCapturedInLedgerListener',
        'implementingClassName' => 'App\\Domain\\Ledger\\Listeners\\RecordPaymentCapturedInLedgerListener',
        'name' => 'recordPaymentCapturedInLedger',
        'modifiers' => 4,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'App\\Domain\\Ledger\\Actions\\RecordPaymentCapturedInLedger',
            'isIdentifier' => false,
          ),
        ),
        'default' => NULL,
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 13,
        'endLine' => 13,
        'startColumn' => 9,
        'endColumn' => 76,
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
          'recordPaymentCapturedInLedger' => 
          array (
            'name' => 'recordPaymentCapturedInLedger',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'App\\Domain\\Ledger\\Actions\\RecordPaymentCapturedInLedger',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => true,
            'attributes' => 
            array (
            ),
            'startLine' => 13,
            'endLine' => 13,
            'startColumn' => 9,
            'endColumn' => 76,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 12,
        'endLine' => 14,
        'startColumn' => 5,
        'endColumn' => 8,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Domain\\Ledger\\Listeners',
        'declaringClassName' => 'App\\Domain\\Ledger\\Listeners\\RecordPaymentCapturedInLedgerListener',
        'implementingClassName' => 'App\\Domain\\Ledger\\Listeners\\RecordPaymentCapturedInLedgerListener',
        'currentClassName' => 'App\\Domain\\Ledger\\Listeners\\RecordPaymentCapturedInLedgerListener',
        'aliasName' => NULL,
      ),
      'handle' => 
      array (
        'name' => 'handle',
        'parameters' => 
        array (
          'event' => 
          array (
            'name' => 'event',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'App\\Domain\\Payments\\Events\\PaymentCaptured',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 16,
            'endLine' => 16,
            'startColumn' => 28,
            'endColumn' => 49,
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
            'name' => 'void',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 16,
        'endLine' => 19,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Domain\\Ledger\\Listeners',
        'declaringClassName' => 'App\\Domain\\Ledger\\Listeners\\RecordPaymentCapturedInLedgerListener',
        'implementingClassName' => 'App\\Domain\\Ledger\\Listeners\\RecordPaymentCapturedInLedgerListener',
        'currentClassName' => 'App\\Domain\\Ledger\\Listeners\\RecordPaymentCapturedInLedgerListener',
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