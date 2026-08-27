<?php declare(strict_types = 1);

// odsl-/home/miguelsapalo/payparcel/backend/app/Domain/Payments/Actions/ChargeDueInstallments.php-PHPStan\BetterReflection\Reflection\ReflectionClass-App\Domain\Payments\Actions\ChargeDueInstallments
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.3-8.4.24-41d5cd98d8f9602fc32cb36deaf80a27c6c13ac3ef48d38dd9e7b61b2d6fac0a',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'App\\Domain\\Payments\\Actions\\ChargeDueInstallments',
        'filename' => '/home/miguelsapalo/payparcel/backend/app/Domain/Payments/Actions/ChargeDueInstallments.php',
      ),
    ),
    'namespace' => 'App\\Domain\\Payments\\Actions',
    'name' => 'App\\Domain\\Payments\\Actions\\ChargeDueInstallments',
    'shortName' => 'ChargeDueInstallments',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 65568,
    'docComment' => '/**
 * Cobra automaticamente as prestações que vencem hoje, com o cartão por
 * omissão do cliente. Chave de idempotência determinística por tentativa
 * (doc 05 §4.2): uuid5("installment:{id}:attempt:{n}").
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 20,
    'endLine' => 86,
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
      'chargeInstallment' => 
      array (
        'declaringClassName' => 'App\\Domain\\Payments\\Actions\\ChargeDueInstallments',
        'implementingClassName' => 'App\\Domain\\Payments\\Actions\\ChargeDueInstallments',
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
        'startLine' => 23,
        'endLine' => 23,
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
            'startLine' => 23,
            'endLine' => 23,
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
        'startLine' => 22,
        'endLine' => 24,
        'startColumn' => 5,
        'endColumn' => 8,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Domain\\Payments\\Actions',
        'declaringClassName' => 'App\\Domain\\Payments\\Actions\\ChargeDueInstallments',
        'implementingClassName' => 'App\\Domain\\Payments\\Actions\\ChargeDueInstallments',
        'currentClassName' => 'App\\Domain\\Payments\\Actions\\ChargeDueInstallments',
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
 * @return array{charged: int, skipped: int}
 */',
        'startLine' => 29,
        'endLine' => 50,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Domain\\Payments\\Actions',
        'declaringClassName' => 'App\\Domain\\Payments\\Actions\\ChargeDueInstallments',
        'implementingClassName' => 'App\\Domain\\Payments\\Actions\\ChargeDueInstallments',
        'currentClassName' => 'App\\Domain\\Payments\\Actions\\ChargeDueInstallments',
        'aliasName' => NULL,
      ),
      'charge' => 
      array (
        'name' => 'charge',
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
            'startLine' => 52,
            'endLine' => 52,
            'startColumn' => 29,
            'endColumn' => 52,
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
        'startLine' => 52,
        'endLine' => 85,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'App\\Domain\\Payments\\Actions',
        'declaringClassName' => 'App\\Domain\\Payments\\Actions\\ChargeDueInstallments',
        'implementingClassName' => 'App\\Domain\\Payments\\Actions\\ChargeDueInstallments',
        'currentClassName' => 'App\\Domain\\Payments\\Actions\\ChargeDueInstallments',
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