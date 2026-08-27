<?php declare(strict_types = 1);

// odsl-/home/miguelsapalo/payparcel/backend/app/Domain/Merchants/Models/MerchantUser.php-PHPStan\BetterReflection\Reflection\ReflectionClass-App\Domain\Merchants\Models\MerchantUser
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.3-8.4.24-57ccb00ec2d301bcba8141b82e99a6ad1cf44babc1d90facbe4fcb8ce13e54a0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
        'filename' => '/home/miguelsapalo/payparcel/backend/app/Domain/Merchants/Models/MerchantUser.php',
      ),
    ),
    'namespace' => 'App\\Domain\\Merchants\\Models',
    'name' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
    'shortName' => 'MerchantUser',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * @property int $id
 * @property int $merchant_id
 * @property int $user_id
 * @property MerchantUserRole $role
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 20,
    'endLine' => 54,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => 'Illuminate\\Database\\Eloquent\\Model',
    'implementsClassNames' => 
    array (
    ),
    'traitClassNames' => 
    array (
      0 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
    ),
    'immediateConstants' => 
    array (
    ),
    'immediateProperties' => 
    array (
      'fillable' => 
      array (
        'declaringClassName' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
        'implementingClassName' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
        'name' => 'fillable',
        'modifiers' => 2,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[\'merchant_id\', \'user_id\', \'role\']',
          'attributes' => 
          array (
            'startLine' => 25,
            'endLine' => 29,
            'startTokenPos' => 70,
            'startFilePos' => 600,
            'endTokenPos' => 81,
            'endFilePos' => 664,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 25,
        'endLine' => 29,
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
        'startLine' => 31,
        'endLine' => 36,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'App\\Domain\\Merchants\\Models',
        'declaringClassName' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
        'implementingClassName' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
        'currentClassName' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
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
            'name' => 'Database\\Factories\\MerchantUserFactory',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 38,
        'endLine' => 41,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 18,
        'namespace' => 'App\\Domain\\Merchants\\Models',
        'declaringClassName' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
        'implementingClassName' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
        'currentClassName' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
        'aliasName' => NULL,
      ),
      'merchant' => 
      array (
        'name' => 'merchant',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/** @return BelongsTo<Merchant, $this> */',
        'startLine' => 44,
        'endLine' => 47,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Domain\\Merchants\\Models',
        'declaringClassName' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
        'implementingClassName' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
        'currentClassName' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
        'aliasName' => NULL,
      ),
      'user' => 
      array (
        'name' => 'user',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/** @return BelongsTo<User, $this> */',
        'startLine' => 50,
        'endLine' => 53,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Domain\\Merchants\\Models',
        'declaringClassName' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
        'implementingClassName' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
        'currentClassName' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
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