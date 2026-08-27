<?php declare(strict_types = 1);

// odsl-/home/miguelsapalo/payparcel/backend/app/Domain/Installments/Services/InstallmentCalculator.php-PHPStan\BetterReflection\Reflection\ReflectionClass-App\Domain\Installments\Services\InstallmentCalculator
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.3-8.4.24-2383383a39d0eea2a2a59cfa1ae8a0d49d917dee0e91947921491977b1b8618e',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'App\\Domain\\Installments\\Services\\InstallmentCalculator',
        'filename' => '/home/miguelsapalo/payparcel/backend/app/Domain/Installments/Services/InstallmentCalculator.php',
      ),
    ),
    'namespace' => 'App\\Domain\\Installments\\Services',
    'name' => 'App\\Domain\\Installments\\Services\\InstallmentCalculator',
    'shortName' => 'InstallmentCalculator',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 65568,
    'docComment' => '/**
 * Cálculo documentado em 05-dominio-financeiro.md §6:
 * base = floor(total / n); o resto soma-se à 1.ª prestação.
 * Invariante: SUM(prestações) = total.
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 15,
    'endLine' => 45,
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
      'ALLOWED_COUNTS' => 
      array (
        'declaringClassName' => 'App\\Domain\\Installments\\Services\\InstallmentCalculator',
        'implementingClassName' => 'App\\Domain\\Installments\\Services\\InstallmentCalculator',
        'name' => 'ALLOWED_COUNTS',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '[3, 4, 6, 12]',
          'attributes' => 
          array (
            'startLine' => 18,
            'endLine' => 18,
            'startTokenPos' => 47,
            'startFilePos' => 428,
            'endTokenPos' => 58,
            'endFilePos' => 440,
          ),
        ),
        'docComment' => '/** @var list<int> */',
        'attributes' => 
        array (
        ),
        'startLine' => 18,
        'endLine' => 18,
        'startColumn' => 5,
        'endColumn' => 48,
      ),
    ),
    'immediateProperties' => 
    array (
    ),
    'immediateMethods' => 
    array (
      'split' => 
      array (
        'name' => 'split',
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
            'startLine' => 23,
            'endLine' => 23,
            'startColumn' => 27,
            'endColumn' => 38,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'numberOfInstallments' => 
          array (
            'name' => 'numberOfInstallments',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'int',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 23,
            'endLine' => 23,
            'startColumn' => 41,
            'endColumn' => 65,
            'parameterIndex' => 1,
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
 * @return list<Money> valores por prestação, índice 0 = 1.ª prestação
 */',
        'startLine' => 23,
        'endLine' => 44,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => true,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Domain\\Installments\\Services',
        'declaringClassName' => 'App\\Domain\\Installments\\Services\\InstallmentCalculator',
        'implementingClassName' => 'App\\Domain\\Installments\\Services\\InstallmentCalculator',
        'currentClassName' => 'App\\Domain\\Installments\\Services\\InstallmentCalculator',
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