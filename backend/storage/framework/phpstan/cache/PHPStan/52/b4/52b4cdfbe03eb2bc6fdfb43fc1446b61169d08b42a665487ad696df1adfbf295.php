<?php declare(strict_types = 1);

// odsl-/home/miguelsapalo/payparcel/backend/app/Domain/Ledger/Models/LedgerTransaction.php-PHPStan\BetterReflection\Reflection\ReflectionClass-App\Domain\Ledger\Models\LedgerTransaction
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.3-8.4.24-142aaad440d36d3a3d13cea5aa34029915ef16719d60c7d5e2fae69b7f4bff11',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'App\\Domain\\Ledger\\Models\\LedgerTransaction',
        'filename' => '/home/miguelsapalo/payparcel/backend/app/Domain/Ledger/Models/LedgerTransaction.php',
      ),
    ),
    'namespace' => 'App\\Domain\\Ledger\\Models',
    'name' => 'App\\Domain\\Ledger\\Models\\LedgerTransaction',
    'shortName' => 'LedgerTransaction',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * @property int $id
 * @property string $uuid
 * @property LedgerTransactionType $type
 * @property string $reference_type
 * @property int $reference_id
 * @property string|null $description
 * @property Carbon $created_at
 * @property-read Collection<int, LedgerEntry> $entries
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 27,
    'endLine' => 59,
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
      2 => 'App\\Domain\\Ledger\\Concerns\\Immutable',
    ),
    'immediateConstants' => 
    array (
      'UPDATED_AT' => 
      array (
        'declaringClassName' => 'App\\Domain\\Ledger\\Models\\LedgerTransaction',
        'implementingClassName' => 'App\\Domain\\Ledger\\Models\\LedgerTransaction',
        'name' => 'UPDATED_AT',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => 'null',
          'attributes' => 
          array (
            'startLine' => 32,
            'endLine' => 32,
            'startTokenPos' => 93,
            'startFilePos' => 929,
            'endTokenPos' => 93,
            'endFilePos' => 932,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 32,
        'endLine' => 32,
        'startColumn' => 5,
        'endColumn' => 35,
      ),
    ),
    'immediateProperties' => 
    array (
      'fillable' => 
      array (
        'declaringClassName' => 'App\\Domain\\Ledger\\Models\\LedgerTransaction',
        'implementingClassName' => 'App\\Domain\\Ledger\\Models\\LedgerTransaction',
        'name' => 'fillable',
        'modifiers' => 2,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[\'type\', \'reference_type\', \'reference_id\', \'description\']',
          'attributes' => 
          array (
            'startLine' => 34,
            'endLine' => 39,
            'startTokenPos' => 102,
            'startFilePos' => 962,
            'endTokenPos' => 116,
            'endFilePos' => 1057,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 34,
        'endLine' => 39,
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
        'startLine' => 41,
        'endLine' => 47,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'App\\Domain\\Ledger\\Models',
        'declaringClassName' => 'App\\Domain\\Ledger\\Models\\LedgerTransaction',
        'implementingClassName' => 'App\\Domain\\Ledger\\Models\\LedgerTransaction',
        'currentClassName' => 'App\\Domain\\Ledger\\Models\\LedgerTransaction',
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
            'name' => 'Database\\Factories\\LedgerTransactionFactory',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 49,
        'endLine' => 52,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 18,
        'namespace' => 'App\\Domain\\Ledger\\Models',
        'declaringClassName' => 'App\\Domain\\Ledger\\Models\\LedgerTransaction',
        'implementingClassName' => 'App\\Domain\\Ledger\\Models\\LedgerTransaction',
        'currentClassName' => 'App\\Domain\\Ledger\\Models\\LedgerTransaction',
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
        'startLine' => 55,
        'endLine' => 58,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Domain\\Ledger\\Models',
        'declaringClassName' => 'App\\Domain\\Ledger\\Models\\LedgerTransaction',
        'implementingClassName' => 'App\\Domain\\Ledger\\Models\\LedgerTransaction',
        'currentClassName' => 'App\\Domain\\Ledger\\Models\\LedgerTransaction',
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