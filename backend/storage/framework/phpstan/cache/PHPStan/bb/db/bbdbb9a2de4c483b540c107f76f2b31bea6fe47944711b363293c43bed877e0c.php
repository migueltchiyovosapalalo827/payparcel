<?php declare(strict_types = 1);

// odsl-/home/miguelsapalo/payparcel/backend/app/Domain/Merchants/Models/Merchant.php-PHPStan\BetterReflection\Reflection\ReflectionClass-App\Domain\Merchants\Models\Merchant
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.3-8.4.24-09aa332768b8a71d9d7ff002ed017b775a9a10a951f33fad68bded055496aa61',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'App\\Domain\\Merchants\\Models\\Merchant',
        'filename' => '/home/miguelsapalo/payparcel/backend/app/Domain/Merchants/Models/Merchant.php',
      ),
    ),
    'namespace' => 'App\\Domain\\Merchants\\Models',
    'name' => 'App\\Domain\\Merchants\\Models\\Merchant',
    'shortName' => 'Merchant',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * @property int $id
 * @property string $uuid
 * @property string $name
 * @property string $legal_name
 * @property string $tax_number
 * @property string $email
 * @property string|null $phone
 * @property MerchantStatus $status
 * @property string $commission_rate
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 27,
    'endLine' => 66,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => 'Illuminate\\Database\\Eloquent\\Model',
    'implementsClassNames' => 
    array (
    ),
    'traitClassNames' => 
    array (
      0 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
      1 => 'App\\Domain\\Shared\\Concerns\\HasUuid',
      2 => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
    ),
    'immediateConstants' => 
    array (
    ),
    'immediateProperties' => 
    array (
      'fillable' => 
      array (
        'declaringClassName' => 'App\\Domain\\Merchants\\Models\\Merchant',
        'implementingClassName' => 'App\\Domain\\Merchants\\Models\\Merchant',
        'name' => 'fillable',
        'modifiers' => 2,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[\'name\', \'legal_name\', \'tax_number\', \'email\', \'phone\', \'status\', \'commission_rate\']',
          'attributes' => 
          array (
            'startLine' => 32,
            'endLine' => 40,
            'startTokenPos' => 86,
            'startFilePos' => 855,
            'endTokenPos' => 109,
            'endFilePos' => 1000,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 32,
        'endLine' => 40,
        'startColumn' => 5,
        'endColumn' => 6,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
    ),
    'immediateMethods' => 
    array (
      'casts' => 
      array (
        'name' => 'casts',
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
        'docComment' => NULL,
        'startLine' => 42,
        'endLine' => 48,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'App\\Domain\\Merchants\\Models',
        'declaringClassName' => 'App\\Domain\\Merchants\\Models\\Merchant',
        'implementingClassName' => 'App\\Domain\\Merchants\\Models\\Merchant',
        'currentClassName' => 'App\\Domain\\Merchants\\Models\\Merchant',
        'aliasName' => NULL,
      ),
      'newFactory' => 
      array (
        'name' => 'newFactory',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Database\\Factories\\MerchantFactory',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 50,
        'endLine' => 53,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 18,
        'namespace' => 'App\\Domain\\Merchants\\Models',
        'declaringClassName' => 'App\\Domain\\Merchants\\Models\\Merchant',
        'implementingClassName' => 'App\\Domain\\Merchants\\Models\\Merchant',
        'currentClassName' => 'App\\Domain\\Merchants\\Models\\Merchant',
        'aliasName' => NULL,
      ),
      'merchantUsers' => 
      array (
        'name' => 'merchantUsers',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/** @return HasMany<MerchantUser, $this> */',
        'startLine' => 56,
        'endLine' => 59,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Domain\\Merchants\\Models',
        'declaringClassName' => 'App\\Domain\\Merchants\\Models\\Merchant',
        'implementingClassName' => 'App\\Domain\\Merchants\\Models\\Merchant',
        'currentClassName' => 'App\\Domain\\Merchants\\Models\\Merchant',
        'aliasName' => NULL,
      ),
      'products' => 
      array (
        'name' => 'products',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/** @return HasMany<Product, $this> */',
        'startLine' => 62,
        'endLine' => 65,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Domain\\Merchants\\Models',
        'declaringClassName' => 'App\\Domain\\Merchants\\Models\\Merchant',
        'implementingClassName' => 'App\\Domain\\Merchants\\Models\\Merchant',
        'currentClassName' => 'App\\Domain\\Merchants\\Models\\Merchant',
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