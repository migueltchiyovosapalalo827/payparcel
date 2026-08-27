<?php declare(strict_types = 1);

// odsl-/home/miguelsapalo/payparcel/backend/app/Domain/Orders/Services/OrderReferenceGenerator.php-PHPStan\BetterReflection\Reflection\ReflectionClass-App\Domain\Orders\Services\OrderReferenceGenerator
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.3-8.4.24-3a04b4d965e625a3de46b9e743a53d93fcec0d50dad98ced7124080ab990f4eb',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'App\\Domain\\Orders\\Services\\OrderReferenceGenerator',
        'filename' => '/home/miguelsapalo/payparcel/backend/app/Domain/Orders/Services/OrderReferenceGenerator.php',
      ),
    ),
    'namespace' => 'App\\Domain\\Orders\\Services',
    'name' => 'App\\Domain\\Orders\\Services\\OrderReferenceGenerator',
    'shortName' => 'OrderReferenceGenerator',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 65568,
    'docComment' => '/**
 * Gera referências únicas ORD-YYYY-NNNNN com contador anual,
 * seguro sob concorrência (lock na linha do ano).
 * Deve ser chamado dentro de uma transação de base de dados.
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 14,
    'endLine' => 36,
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
      'next' => 
      array (
        'name' => 'next',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 16,
        'endLine' => 35,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Domain\\Orders\\Services',
        'declaringClassName' => 'App\\Domain\\Orders\\Services\\OrderReferenceGenerator',
        'implementingClassName' => 'App\\Domain\\Orders\\Services\\OrderReferenceGenerator',
        'currentClassName' => 'App\\Domain\\Orders\\Services\\OrderReferenceGenerator',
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