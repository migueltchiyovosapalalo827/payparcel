<?php declare(strict_types = 1);

// odsl-/home/miguelsapalo/payparcel/backend/app/Domain/Installments/Services/InstallmentScheduler.php-PHPStan\BetterReflection\Reflection\ReflectionClass-App\Domain\Installments\Services\InstallmentScheduler
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.3-8.4.24-ff6232b4b4e25f10d810f910f8bdecd03af928747f257ccd5ac4df3981b83d51',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'App\\Domain\\Installments\\Services\\InstallmentScheduler',
        'filename' => '/home/miguelsapalo/payparcel/backend/app/Domain/Installments/Services/InstallmentScheduler.php',
      ),
    ),
    'namespace' => 'App\\Domain\\Installments\\Services',
    'name' => 'App\\Domain\\Installments\\Services\\InstallmentScheduler',
    'shortName' => 'InstallmentScheduler',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 65568,
    'docComment' => '/**
 * Datas de vencimento (05-dominio-financeiro.md §6): 1.ª prestação em
 * first_payment_at; a n-ésima em first_payment_at + (n-1) meses, ancorada
 * ao dia original — se o mês não tiver esse dia, usa o último dia do mês.
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 14,
    'endLine' => 29,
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
      'schedule' => 
      array (
        'name' => 'schedule',
        'parameters' => 
        array (
          'firstPaymentAt' => 
          array (
            'name' => 'firstPaymentAt',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Carbon\\CarbonImmutable',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 19,
            'endLine' => 19,
            'startColumn' => 30,
            'endColumn' => 60,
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
            'startLine' => 19,
            'endLine' => 19,
            'startColumn' => 63,
            'endColumn' => 87,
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
 * @return list<CarbonImmutable> datas por prestação, índice 0 = 1.ª prestação
 */',
        'startLine' => 19,
        'endLine' => 28,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Domain\\Installments\\Services',
        'declaringClassName' => 'App\\Domain\\Installments\\Services\\InstallmentScheduler',
        'implementingClassName' => 'App\\Domain\\Installments\\Services\\InstallmentScheduler',
        'currentClassName' => 'App\\Domain\\Installments\\Services\\InstallmentScheduler',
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