<?php declare(strict_types = 1);

// odsl-/home/miguelsapalo/payparcel/backend/app/Domain/Refunds/Models/Refund.php-PHPStan\BetterReflection\Reflection\ReflectionClass-App\Domain\Refunds\Models\Refund
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.3-8.4.24-321c6e2af4e43908f30ff692f2a7679fd2b5ec9eda9037e44a769c557a780063',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'App\\Domain\\Refunds\\Models\\Refund',
        'filename' => '/home/miguelsapalo/payparcel/backend/app/Domain/Refunds/Models/Refund.php',
      ),
    ),
    'namespace' => 'App\\Domain\\Refunds\\Models',
    'name' => 'App\\Domain\\Refunds\\Models\\Refund',
    'shortName' => 'Refund',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * @property int $id
 * @property string $uuid
 * @property int $payment_id
 * @property int $requested_by
 * @property string|null $provider_reference
 * @property string $idempotency_key
 * @property int $amount
 * @property string $currency
 * @property string|null $reason
 * @property RefundStatus $status
 * @property Carbon|null $completed_at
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
        'declaringClassName' => 'App\\Domain\\Refunds\\Models\\Refund',
        'implementingClassName' => 'App\\Domain\\Refunds\\Models\\Refund',
        'name' => 'fillable',
        'modifiers' => 2,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[\'payment_id\', \'requested_by\', \'provider_reference\', \'idempotency_key\', \'amount\', \'currency\', \'reason\', \'status\', \'completed_at\']',
          'attributes' => 
          array (
            'startLine' => 35,
            'endLine' => 45,
            'startTokenPos' => 88,
            'startFilePos' => 931,
            'endTokenPos' => 117,
            'endFilePos' => 1138,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 35,
        'endLine' => 45,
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
        'startLine' => 47,
        'endLine' => 54,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'App\\Domain\\Refunds\\Models',
        'declaringClassName' => 'App\\Domain\\Refunds\\Models\\Refund',
        'implementingClassName' => 'App\\Domain\\Refunds\\Models\\Refund',
        'currentClassName' => 'App\\Domain\\Refunds\\Models\\Refund',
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
            'name' => 'Database\\Factories\\RefundFactory',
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
        'namespace' => 'App\\Domain\\Refunds\\Models',
        'declaringClassName' => 'App\\Domain\\Refunds\\Models\\Refund',
        'implementingClassName' => 'App\\Domain\\Refunds\\Models\\Refund',
        'currentClassName' => 'App\\Domain\\Refunds\\Models\\Refund',
        'aliasName' => NULL,
      ),
      'payment' => 
      array (
        'name' => 'payment',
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
        'docComment' => '/** @return BelongsTo<Payment, $this> */',
        'startLine' => 62,
        'endLine' => 65,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Domain\\Refunds\\Models',
        'declaringClassName' => 'App\\Domain\\Refunds\\Models\\Refund',
        'implementingClassName' => 'App\\Domain\\Refunds\\Models\\Refund',
        'currentClassName' => 'App\\Domain\\Refunds\\Models\\Refund',
        'aliasName' => NULL,
      ),
      'requester' => 
      array (
        'name' => 'requester',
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
        'startLine' => 68,
        'endLine' => 71,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Domain\\Refunds\\Models',
        'declaringClassName' => 'App\\Domain\\Refunds\\Models\\Refund',
        'implementingClassName' => 'App\\Domain\\Refunds\\Models\\Refund',
        'currentClassName' => 'App\\Domain\\Refunds\\Models\\Refund',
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