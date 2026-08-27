<?php declare(strict_types = 1);

// odsl-/home/miguelsapalo/payparcel/backend/app/Domain/Installments/Models/Installment.php-PHPStan\BetterReflection\Reflection\ReflectionClass-App\Domain\Installments\Models\Installment
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.3-8.4.24-15985e9a5b1627a88d789cee0c87853752cf627b7031c487f614fa5c921fc7de',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'App\\Domain\\Installments\\Models\\Installment',
        'filename' => '/home/miguelsapalo/payparcel/backend/app/Domain/Installments/Models/Installment.php',
      ),
    ),
    'namespace' => 'App\\Domain\\Installments\\Models',
    'name' => 'App\\Domain\\Installments\\Models\\Installment',
    'shortName' => 'Installment',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * @property int $id
 * @property string $uuid
 * @property int $installment_plan_id
 * @property int $number
 * @property int $amount
 * @property Carbon $due_date
 * @property Carbon|null $paid_at
 * @property InstallmentStatus $status
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 27,
    'endLine' => 68,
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
        'declaringClassName' => 'App\\Domain\\Installments\\Models\\Installment',
        'implementingClassName' => 'App\\Domain\\Installments\\Models\\Installment',
        'name' => 'fillable',
        'modifiers' => 2,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[\'installment_plan_id\', \'number\', \'amount\', \'due_date\', \'paid_at\', \'status\']',
          'attributes' => 
          array (
            'startLine' => 32,
            'endLine' => 39,
            'startTokenPos' => 88,
            'startFilePos' => 868,
            'endTokenPos' => 108,
            'endFilePos' => 998,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 32,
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
        'endLine' => 50,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'App\\Domain\\Installments\\Models',
        'declaringClassName' => 'App\\Domain\\Installments\\Models\\Installment',
        'implementingClassName' => 'App\\Domain\\Installments\\Models\\Installment',
        'currentClassName' => 'App\\Domain\\Installments\\Models\\Installment',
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
            'name' => 'Database\\Factories\\InstallmentFactory',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 52,
        'endLine' => 55,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 18,
        'namespace' => 'App\\Domain\\Installments\\Models',
        'declaringClassName' => 'App\\Domain\\Installments\\Models\\Installment',
        'implementingClassName' => 'App\\Domain\\Installments\\Models\\Installment',
        'currentClassName' => 'App\\Domain\\Installments\\Models\\Installment',
        'aliasName' => NULL,
      ),
      'plan' => 
      array (
        'name' => 'plan',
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
        'docComment' => '/** @return BelongsTo<InstallmentPlan, $this> */',
        'startLine' => 58,
        'endLine' => 61,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Domain\\Installments\\Models',
        'declaringClassName' => 'App\\Domain\\Installments\\Models\\Installment',
        'implementingClassName' => 'App\\Domain\\Installments\\Models\\Installment',
        'currentClassName' => 'App\\Domain\\Installments\\Models\\Installment',
        'aliasName' => NULL,
      ),
      'payments' => 
      array (
        'name' => 'payments',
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
        'docComment' => '/** @return HasMany<Payment, $this> */',
        'startLine' => 64,
        'endLine' => 67,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Domain\\Installments\\Models',
        'declaringClassName' => 'App\\Domain\\Installments\\Models\\Installment',
        'implementingClassName' => 'App\\Domain\\Installments\\Models\\Installment',
        'currentClassName' => 'App\\Domain\\Installments\\Models\\Installment',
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