<?php declare(strict_types = 1);

// odsl-/home/miguelsapalo/payparcel/backend/app/Domain/Ledger/Models/LedgerEntry.php-PHPStan\BetterReflection\Reflection\ReflectionClass-App\Domain\Ledger\Models\LedgerEntry
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.3-8.4.24-c6ce0dbfab7225195ff3d5ad691bf6fd1f163cfc7a71e059821ed78afd8ca5fc',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'App\\Domain\\Ledger\\Models\\LedgerEntry',
        'filename' => '/home/miguelsapalo/payparcel/backend/app/Domain/Ledger/Models/LedgerEntry.php',
      ),
    ),
    'namespace' => 'App\\Domain\\Ledger\\Models',
    'name' => 'App\\Domain\\Ledger\\Models\\LedgerEntry',
    'shortName' => 'LedgerEntry',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * @property int $id
 * @property int $ledger_transaction_id
 * @property int $account_id
 * @property EntryDirection $direction
 * @property int $amount
 * @property string $currency
 * @property Carbon $created_at
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 22,
    'endLine' => 55,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => 'Illuminate\\Database\\Eloquent\\Model',
    'implementsClassNames' => 
    array (
    ),
    'traitClassNames' => 
    array (
      0 => 'App\\Domain\\Ledger\\Concerns\\Immutable',
    ),
    'immediateConstants' => 
    array (
      'UPDATED_AT' => 
      array (
        'declaringClassName' => 'App\\Domain\\Ledger\\Models\\LedgerEntry',
        'implementingClassName' => 'App\\Domain\\Ledger\\Models\\LedgerEntry',
        'name' => 'UPDATED_AT',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => 'null',
          'attributes' => 
          array (
            'startLine' => 26,
            'endLine' => 26,
            'startTokenPos' => 65,
            'startFilePos' => 590,
            'endTokenPos' => 65,
            'endFilePos' => 593,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 26,
        'endLine' => 26,
        'startColumn' => 5,
        'endColumn' => 35,
      ),
    ),
    'immediateProperties' => 
    array (
      'fillable' => 
      array (
        'declaringClassName' => 'App\\Domain\\Ledger\\Models\\LedgerEntry',
        'implementingClassName' => 'App\\Domain\\Ledger\\Models\\LedgerEntry',
        'name' => 'fillable',
        'modifiers' => 2,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[\'ledger_transaction_id\', \'account_id\', \'direction\', \'amount\', \'currency\']',
          'attributes' => 
          array (
            'startLine' => 28,
            'endLine' => 34,
            'startTokenPos' => 74,
            'startFilePos' => 623,
            'endTokenPos' => 91,
            'endFilePos' => 743,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 28,
        'endLine' => 34,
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
        'startLine' => 36,
        'endLine' => 42,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'App\\Domain\\Ledger\\Models',
        'declaringClassName' => 'App\\Domain\\Ledger\\Models\\LedgerEntry',
        'implementingClassName' => 'App\\Domain\\Ledger\\Models\\LedgerEntry',
        'currentClassName' => 'App\\Domain\\Ledger\\Models\\LedgerEntry',
        'aliasName' => NULL,
      ),
      'transaction' => 
      array (
        'name' => 'transaction',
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
        'docComment' => '/** @return BelongsTo<LedgerTransaction, $this> */',
        'startLine' => 45,
        'endLine' => 48,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Domain\\Ledger\\Models',
        'declaringClassName' => 'App\\Domain\\Ledger\\Models\\LedgerEntry',
        'implementingClassName' => 'App\\Domain\\Ledger\\Models\\LedgerEntry',
        'currentClassName' => 'App\\Domain\\Ledger\\Models\\LedgerEntry',
        'aliasName' => NULL,
      ),
      'account' => 
      array (
        'name' => 'account',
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
        'docComment' => '/** @return BelongsTo<Account, $this> */',
        'startLine' => 51,
        'endLine' => 54,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Domain\\Ledger\\Models',
        'declaringClassName' => 'App\\Domain\\Ledger\\Models\\LedgerEntry',
        'implementingClassName' => 'App\\Domain\\Ledger\\Models\\LedgerEntry',
        'currentClassName' => 'App\\Domain\\Ledger\\Models\\LedgerEntry',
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