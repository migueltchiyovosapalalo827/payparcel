<?php declare(strict_types = 1);

// odsl-/home/miguelsapalo/payparcel/backend/app/Domain/Installments/Models/InstallmentPlan.php-PHPStan\BetterReflection\Reflection\ReflectionClass-App\Domain\Installments\Models\InstallmentPlan
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.3-8.4.24-57d8acae5ad3b2568250e602f6c611b24960d11f07863d43d4dbf4075c50c378',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'App\\Domain\\Installments\\Models\\InstallmentPlan',
        'filename' => '/home/miguelsapalo/payparcel/backend/app/Domain/Installments/Models/InstallmentPlan.php',
      ),
    ),
    'namespace' => 'App\\Domain\\Installments\\Models',
    'name' => 'App\\Domain\\Installments\\Models\\InstallmentPlan',
    'shortName' => 'InstallmentPlan',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * @property int $id
 * @property string $uuid
 * @property int $order_id
 * @property int $number_of_installments
 * @property int $installment_amount
 * @property string $interest_rate
 * @property int $total_amount
 * @property Carbon $first_payment_at
 * @property InstallmentPlanStatus $status
 * @property-read Collection<int, Installment> $installments
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 30,
    'endLine' => 72,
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
        'declaringClassName' => 'App\\Domain\\Installments\\Models\\InstallmentPlan',
        'implementingClassName' => 'App\\Domain\\Installments\\Models\\InstallmentPlan',
        'name' => 'fillable',
        'modifiers' => 2,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[\'order_id\', \'number_of_installments\', \'installment_amount\', \'interest_rate\', \'total_amount\', \'first_payment_at\', \'status\']',
          'attributes' => 
          array (
            'startLine' => 35,
            'endLine' => 43,
            'startTokenPos' => 93,
            'startFilePos' => 1047,
            'endTokenPos' => 116,
            'endFilePos' => 1232,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 35,
        'endLine' => 43,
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
        'startLine' => 45,
        'endLine' => 54,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'App\\Domain\\Installments\\Models',
        'declaringClassName' => 'App\\Domain\\Installments\\Models\\InstallmentPlan',
        'implementingClassName' => 'App\\Domain\\Installments\\Models\\InstallmentPlan',
        'currentClassName' => 'App\\Domain\\Installments\\Models\\InstallmentPlan',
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
            'name' => 'Database\\Factories\\InstallmentPlanFactory',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 56,
        'endLine' => 59,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 18,
        'namespace' => 'App\\Domain\\Installments\\Models',
        'declaringClassName' => 'App\\Domain\\Installments\\Models\\InstallmentPlan',
        'implementingClassName' => 'App\\Domain\\Installments\\Models\\InstallmentPlan',
        'currentClassName' => 'App\\Domain\\Installments\\Models\\InstallmentPlan',
        'aliasName' => NULL,
      ),
      'order' => 
      array (
        'name' => 'order',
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
        'docComment' => '/** @return BelongsTo<Order, $this> */',
        'startLine' => 62,
        'endLine' => 65,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Domain\\Installments\\Models',
        'declaringClassName' => 'App\\Domain\\Installments\\Models\\InstallmentPlan',
        'implementingClassName' => 'App\\Domain\\Installments\\Models\\InstallmentPlan',
        'currentClassName' => 'App\\Domain\\Installments\\Models\\InstallmentPlan',
        'aliasName' => NULL,
      ),
      'installments' => 
      array (
        'name' => 'installments',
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
        'docComment' => '/** @return HasMany<Installment, $this> */',
        'startLine' => 68,
        'endLine' => 71,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Domain\\Installments\\Models',
        'declaringClassName' => 'App\\Domain\\Installments\\Models\\InstallmentPlan',
        'implementingClassName' => 'App\\Domain\\Installments\\Models\\InstallmentPlan',
        'currentClassName' => 'App\\Domain\\Installments\\Models\\InstallmentPlan',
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