<?php declare(strict_types = 1);

// odsl-/home/miguelsapalo/payparcel/backend/app/Domain/Payments/Actions/RetryFailedPayments.php-PHPStan\BetterReflection\Reflection\ReflectionClass-App\Domain\Payments\Actions\RetryFailedPayments
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.3-8.4.24-0e1fa8e3da298398b1c01e4d3d764a62b62a65f5427ad317df106bb9ed0e27f6',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'App\\Domain\\Payments\\Actions\\RetryFailedPayments',
        'filename' => '/home/miguelsapalo/payparcel/backend/app/Domain/Payments/Actions/RetryFailedPayments.php',
      ),
    ),
    'namespace' => 'App\\Domain\\Payments\\Actions',
    'name' => 'App\\Domain\\Payments\\Actions\\RetryFailedPayments',
    'shortName' => 'RetryFailedPayments',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 65568,
    'docComment' => '/**
 * Retentativas de pagamento falhado (doc 05 §7): D+1 e D+3 após o vencimento.
 * D+5 esgota as tentativas — a prestação já está overdue via o job diário.
 * Cada retentativa cria um novo payment com chave determinística.
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 20,
    'endLine' => 102,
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
      'RETRY_OFFSETS_DAYS' => 
      array (
        'declaringClassName' => 'App\\Domain\\Payments\\Actions\\RetryFailedPayments',
        'implementingClassName' => 'App\\Domain\\Payments\\Actions\\RetryFailedPayments',
        'name' => 'RETRY_OFFSETS_DAYS',
        'modifiers' => 4,
        'type' => NULL,
        'value' => 
        array (
          'code' => '[1, 3]',
          'attributes' => 
          array (
            'startLine' => 23,
            'endLine' => 23,
            'startTokenPos' => 72,
            'startFilePos' => 693,
            'endTokenPos' => 77,
            'endFilePos' => 698,
          ),
        ),
        'docComment' => '/** @var list<int> */',
        'attributes' => 
        array (
        ),
        'startLine' => 23,
        'endLine' => 23,
        'startColumn' => 5,
        'endColumn' => 46,
      ),
      'MAX_PAYMENTS' => 
      array (
        'declaringClassName' => 'App\\Domain\\Payments\\Actions\\RetryFailedPayments',
        'implementingClassName' => 'App\\Domain\\Payments\\Actions\\RetryFailedPayments',
        'name' => 'MAX_PAYMENTS',
        'modifiers' => 4,
        'type' => NULL,
        'value' => 
        array (
          'code' => '3',
          'attributes' => 
          array (
            'startLine' => 25,
            'endLine' => 25,
            'startTokenPos' => 88,
            'startFilePos' => 735,
            'endTokenPos' => 88,
            'endFilePos' => 735,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 25,
        'endLine' => 25,
        'startColumn' => 5,
        'endColumn' => 35,
      ),
    ),
    'immediateProperties' => 
    array (
      'chargeInstallment' => 
      array (
        'declaringClassName' => 'App\\Domain\\Payments\\Actions\\RetryFailedPayments',
        'implementingClassName' => 'App\\Domain\\Payments\\Actions\\RetryFailedPayments',
        'name' => 'chargeInstallment',
        'modifiers' => 4,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'App\\Domain\\Payments\\Actions\\ChargeInstallment',
            'isIdentifier' => false,
          ),
        ),
        'default' => NULL,
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 28,
        'endLine' => 28,
        'startColumn' => 9,
        'endColumn' => 52,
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
          'chargeInstallment' => 
          array (
            'name' => 'chargeInstallment',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'App\\Domain\\Payments\\Actions\\ChargeInstallment',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => true,
            'attributes' => 
            array (
            ),
            'startLine' => 28,
            'endLine' => 28,
            'startColumn' => 9,
            'endColumn' => 52,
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
        'startLine' => 27,
        'endLine' => 29,
        'startColumn' => 5,
        'endColumn' => 8,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Domain\\Payments\\Actions',
        'declaringClassName' => 'App\\Domain\\Payments\\Actions\\RetryFailedPayments',
        'implementingClassName' => 'App\\Domain\\Payments\\Actions\\RetryFailedPayments',
        'currentClassName' => 'App\\Domain\\Payments\\Actions\\RetryFailedPayments',
        'aliasName' => NULL,
      ),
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
 * @return array{retried: int, skipped: int}
 */',
        'startLine' => 34,
        'endLine' => 60,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Domain\\Payments\\Actions',
        'declaringClassName' => 'App\\Domain\\Payments\\Actions\\RetryFailedPayments',
        'implementingClassName' => 'App\\Domain\\Payments\\Actions\\RetryFailedPayments',
        'currentClassName' => 'App\\Domain\\Payments\\Actions\\RetryFailedPayments',
        'aliasName' => NULL,
      ),
      'retry' => 
      array (
        'name' => 'retry',
        'parameters' => 
        array (
          'installment' => 
          array (
            'name' => 'installment',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'App\\Domain\\Installments\\Models\\Installment',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 62,
            'endLine' => 62,
            'startColumn' => 28,
            'endColumn' => 51,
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
            'name' => 'bool',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 62,
        'endLine' => 101,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'App\\Domain\\Payments\\Actions',
        'declaringClassName' => 'App\\Domain\\Payments\\Actions\\RetryFailedPayments',
        'implementingClassName' => 'App\\Domain\\Payments\\Actions\\RetryFailedPayments',
        'currentClassName' => 'App\\Domain\\Payments\\Actions\\RetryFailedPayments',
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