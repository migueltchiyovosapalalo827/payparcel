<?php declare(strict_types = 1);

// odsl-/home/miguelsapalo/payparcel/backend/app/Domain/Installments/Actions/SimulateInstallmentPlans.php-PHPStan\BetterReflection\Reflection\ReflectionClass-App\Domain\Installments\Actions\SimulateInstallmentPlans
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.3-8.4.24-3bc89f69107f5771d945bb561b2459f39180668d68de9d99979fcc940babd736',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'App\\Domain\\Installments\\Actions\\SimulateInstallmentPlans',
        'filename' => '/home/miguelsapalo/payparcel/backend/app/Domain/Installments/Actions/SimulateInstallmentPlans.php',
      ),
    ),
    'namespace' => 'App\\Domain\\Installments\\Actions',
    'name' => 'App\\Domain\\Installments\\Actions\\SimulateInstallmentPlans',
    'shortName' => 'SimulateInstallmentPlans',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 65568,
    'docComment' => NULL,
    'attributes' => 
    array (
    ),
    'startLine' => 11,
    'endLine' => 42,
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
      'calculator' => 
      array (
        'declaringClassName' => 'App\\Domain\\Installments\\Actions\\SimulateInstallmentPlans',
        'implementingClassName' => 'App\\Domain\\Installments\\Actions\\SimulateInstallmentPlans',
        'name' => 'calculator',
        'modifiers' => 4,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'App\\Domain\\Installments\\Services\\InstallmentCalculator',
            'isIdentifier' => false,
          ),
        ),
        'default' => NULL,
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 14,
        'endLine' => 14,
        'startColumn' => 9,
        'endColumn' => 49,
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
          'calculator' => 
          array (
            'name' => 'calculator',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'App\\Domain\\Installments\\Services\\InstallmentCalculator',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => true,
            'attributes' => 
            array (
            ),
            'startLine' => 14,
            'endLine' => 14,
            'startColumn' => 9,
            'endColumn' => 49,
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
        'startLine' => 13,
        'endLine' => 15,
        'startColumn' => 5,
        'endColumn' => 8,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Domain\\Installments\\Actions',
        'declaringClassName' => 'App\\Domain\\Installments\\Actions\\SimulateInstallmentPlans',
        'implementingClassName' => 'App\\Domain\\Installments\\Actions\\SimulateInstallmentPlans',
        'currentClassName' => 'App\\Domain\\Installments\\Actions\\SimulateInstallmentPlans',
        'aliasName' => NULL,
      ),
      'handle' => 
      array (
        'name' => 'handle',
        'parameters' => 
        array (
          'total' => 
          array (
            'name' => 'total',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'App\\Domain\\Shared\\ValueObjects\\Money',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 20,
            'endLine' => 20,
            'startColumn' => 28,
            'endColumn' => 39,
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
            'name' => 'array',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @return list<array{number_of_installments: int, installment_amount: int, first_installment_amount: int, total_amount: int, currency: string}>
 */',
        'startLine' => 20,
        'endLine' => 41,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Domain\\Installments\\Actions',
        'declaringClassName' => 'App\\Domain\\Installments\\Actions\\SimulateInstallmentPlans',
        'implementingClassName' => 'App\\Domain\\Installments\\Actions\\SimulateInstallmentPlans',
        'currentClassName' => 'App\\Domain\\Installments\\Actions\\SimulateInstallmentPlans',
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