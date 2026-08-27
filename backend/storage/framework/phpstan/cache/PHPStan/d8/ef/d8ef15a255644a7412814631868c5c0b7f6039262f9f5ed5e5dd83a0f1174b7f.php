<?php declare(strict_types = 1);

// odsl-/home/miguelsapalo/payparcel/backend/app/Domain/Payments/Models/PaymentAttempt.php-PHPStan\BetterReflection\Reflection\ReflectionClass-App\Domain\Payments\Models\PaymentAttempt
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.3-8.4.24-e2b3a6dd1a309b622a3e46e338a0dd2bf33aef91a0eeeff27c64b373756c3fe5',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'App\\Domain\\Payments\\Models\\PaymentAttempt',
        'filename' => '/home/miguelsapalo/payparcel/backend/app/Domain/Payments/Models/PaymentAttempt.php',
      ),
    ),
    'namespace' => 'App\\Domain\\Payments\\Models',
    'name' => 'App\\Domain\\Payments\\Models\\PaymentAttempt',
    'shortName' => 'PaymentAttempt',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * @property int $id
 * @property int $payment_id
 * @property int $attempt_number
 * @property PaymentAttemptStatus $status
 * @property array<string, mixed>|null $provider_response
 * @property string|null $error_code
 * @property string|null $error_message
 * @property Carbon $attempted_at
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 22,
    'endLine' => 51,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => 'Illuminate\\Database\\Eloquent\\Model',
    'implementsClassNames' => 
    array (
    ),
    'traitClassNames' => 
    array (
    ),
    'immediateConstants' => 
    array (
      'UPDATED_AT' => 
      array (
        'declaringClassName' => 'App\\Domain\\Payments\\Models\\PaymentAttempt',
        'implementingClassName' => 'App\\Domain\\Payments\\Models\\PaymentAttempt',
        'name' => 'UPDATED_AT',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => 'null',
          'attributes' => 
          array (
            'startLine' => 24,
            'endLine' => 24,
            'startTokenPos' => 55,
            'startFilePos' => 619,
            'endTokenPos' => 55,
            'endFilePos' => 622,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 24,
        'endLine' => 24,
        'startColumn' => 5,
        'endColumn' => 35,
      ),
    ),
    'immediateProperties' => 
    array (
      'fillable' => 
      array (
        'declaringClassName' => 'App\\Domain\\Payments\\Models\\PaymentAttempt',
        'implementingClassName' => 'App\\Domain\\Payments\\Models\\PaymentAttempt',
        'name' => 'fillable',
        'modifiers' => 2,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[\'payment_id\', \'attempt_number\', \'status\', \'provider_response\', \'error_code\', \'error_message\', \'attempted_at\']',
          'attributes' => 
          array (
            'startLine' => 26,
            'endLine' => 34,
            'startTokenPos' => 64,
            'startFilePos' => 652,
            'endTokenPos' => 87,
            'endFilePos' => 824,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 26,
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
        'endLine' => 44,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'App\\Domain\\Payments\\Models',
        'declaringClassName' => 'App\\Domain\\Payments\\Models\\PaymentAttempt',
        'implementingClassName' => 'App\\Domain\\Payments\\Models\\PaymentAttempt',
        'currentClassName' => 'App\\Domain\\Payments\\Models\\PaymentAttempt',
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
        'startLine' => 47,
        'endLine' => 50,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Domain\\Payments\\Models',
        'declaringClassName' => 'App\\Domain\\Payments\\Models\\PaymentAttempt',
        'implementingClassName' => 'App\\Domain\\Payments\\Models\\PaymentAttempt',
        'currentClassName' => 'App\\Domain\\Payments\\Models\\PaymentAttempt',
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