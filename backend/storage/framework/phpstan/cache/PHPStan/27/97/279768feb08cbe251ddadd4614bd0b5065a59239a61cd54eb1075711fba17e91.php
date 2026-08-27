<?php declare(strict_types = 1);

// odsl-/home/miguelsapalo/payparcel/backend/app/Domain/Ledger/Models/Account.php-PHPStan\BetterReflection\Reflection\ReflectionClass-App\Domain\Ledger\Models\Account
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.3-8.4.24-8dba14c5ec98f64465653b1db2219b0ea06034c59ef835631497b0a2be642cdc',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'App\\Domain\\Ledger\\Models\\Account',
        'filename' => '/home/miguelsapalo/payparcel/backend/app/Domain/Ledger/Models/Account.php',
      ),
    ),
    'namespace' => 'App\\Domain\\Ledger\\Models',
    'name' => 'App\\Domain\\Ledger\\Models\\Account',
    'shortName' => 'Account',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * @property int $id
 * @property string $uuid
 * @property AccountOwnerType $owner_type
 * @property int|null $owner_id
 * @property AccountType $type
 * @property string $currency
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 23,
    'endLine' => 53,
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
    ),
    'immediateConstants' => 
    array (
    ),
    'immediateProperties' => 
    array (
      'fillable' => 
      array (
        'declaringClassName' => 'App\\Domain\\Ledger\\Models\\Account',
        'implementingClassName' => 'App\\Domain\\Ledger\\Models\\Account',
        'name' => 'fillable',
        'modifiers' => 2,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[\'owner_type\', \'owner_id\', \'type\', \'currency\']',
          'attributes' => 
          array (
            'startLine' => 28,
            'endLine' => 33,
            'startTokenPos' => 78,
            'startFilePos' => 703,
            'endTokenPos' => 92,
            'endFilePos' => 787,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 28,
        'endLine' => 33,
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
        'startLine' => 35,
        'endLine' => 41,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'App\\Domain\\Ledger\\Models',
        'declaringClassName' => 'App\\Domain\\Ledger\\Models\\Account',
        'implementingClassName' => 'App\\Domain\\Ledger\\Models\\Account',
        'currentClassName' => 'App\\Domain\\Ledger\\Models\\Account',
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
            'name' => 'Database\\Factories\\AccountFactory',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 43,
        'endLine' => 46,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 18,
        'namespace' => 'App\\Domain\\Ledger\\Models',
        'declaringClassName' => 'App\\Domain\\Ledger\\Models\\Account',
        'implementingClassName' => 'App\\Domain\\Ledger\\Models\\Account',
        'currentClassName' => 'App\\Domain\\Ledger\\Models\\Account',
        'aliasName' => NULL,
      ),
      'entries' => 
      array (
        'name' => 'entries',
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
        'docComment' => '/** @return HasMany<LedgerEntry, $this> */',
        'startLine' => 49,
        'endLine' => 52,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Domain\\Ledger\\Models',
        'declaringClassName' => 'App\\Domain\\Ledger\\Models\\Account',
        'implementingClassName' => 'App\\Domain\\Ledger\\Models\\Account',
        'currentClassName' => 'App\\Domain\\Ledger\\Models\\Account',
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