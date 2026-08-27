<?php declare(strict_types = 1);

// odsl-/home/miguelsapalo/payparcel/backend/app/Domain/Installments/Actions/MarkOverdueInstallments.php-PHPStan\BetterReflection\Reflection\ReflectionClass-App\Domain\Installments\Actions\MarkOverdueInstallments
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.3-8.4.24-0341e18e27d5e0a63484a121e83cf82a4518f2d432dc83fefdb3b60b0b7502bd',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'App\\Domain\\Installments\\Actions\\MarkOverdueInstallments',
        'filename' => '/home/miguelsapalo/payparcel/backend/app/Domain/Installments/Actions/MarkOverdueInstallments.php',
      ),
    ),
    'namespace' => 'App\\Domain\\Installments\\Actions',
    'name' => 'App\\Domain\\Installments\\Actions\\MarkOverdueInstallments',
    'shortName' => 'MarkOverdueInstallments',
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
    'endLine' => 39,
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
      'stateMachine' => 
      array (
        'declaringClassName' => 'App\\Domain\\Installments\\Actions\\MarkOverdueInstallments',
        'implementingClassName' => 'App\\Domain\\Installments\\Actions\\MarkOverdueInstallments',
        'name' => 'stateMachine',
        'modifiers' => 4,
        'type' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'App\\Domain\\Installments\\Services\\InstallmentStateMachine',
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
        'endColumn' => 53,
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
          'stateMachine' => 
          array (
            'name' => 'stateMachine',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'App\\Domain\\Installments\\Services\\InstallmentStateMachine',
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
            'endColumn' => 53,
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
        'declaringClassName' => 'App\\Domain\\Installments\\Actions\\MarkOverdueInstallments',
        'implementingClassName' => 'App\\Domain\\Installments\\Actions\\MarkOverdueInstallments',
        'currentClassName' => 'App\\Domain\\Installments\\Actions\\MarkOverdueInstallments',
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
            'name' => 'int',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Marca como overdue as prestações pending com vencimento no passado.
 *
 * @return int número de prestações marcadas
 */',
        'startLine' => 22,
        'endLine' => 38,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Domain\\Installments\\Actions',
        'declaringClassName' => 'App\\Domain\\Installments\\Actions\\MarkOverdueInstallments',
        'implementingClassName' => 'App\\Domain\\Installments\\Actions\\MarkOverdueInstallments',
        'currentClassName' => 'App\\Domain\\Installments\\Actions\\MarkOverdueInstallments',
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