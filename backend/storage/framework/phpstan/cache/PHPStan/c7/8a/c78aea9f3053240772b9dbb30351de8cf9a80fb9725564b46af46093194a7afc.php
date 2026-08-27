<?php declare(strict_types = 1);

// odsl-/home/miguelsapalo/payparcel/backend/app/Domain/Risk/Models/RiskAssessment.php-PHPStan\BetterReflection\Reflection\ReflectionClass-App\Domain\Risk\Models\RiskAssessment
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.3-8.4.24-7aef8df7866b1a088f97f82bef36eb12fb80a17209741d3a2daa304f916d2919',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'App\\Domain\\Risk\\Models\\RiskAssessment',
        'filename' => '/home/miguelsapalo/payparcel/backend/app/Domain/Risk/Models/RiskAssessment.php',
      ),
    ),
    'namespace' => 'App\\Domain\\Risk\\Models',
    'name' => 'App\\Domain\\Risk\\Models\\RiskAssessment',
    'shortName' => 'RiskAssessment',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * @property int $id
 * @property string $uuid
 * @property int $order_id
 * @property int $customer_id
 * @property int $score
 * @property RiskLevel $level
 * @property RiskDecision $decision
 * @property array<int, array<string, mixed>> $factors
 * @property Carbon $created_at
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 29,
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
      'UPDATED_AT' => 
      array (
        'declaringClassName' => 'App\\Domain\\Risk\\Models\\RiskAssessment',
        'implementingClassName' => 'App\\Domain\\Risk\\Models\\RiskAssessment',
        'name' => 'UPDATED_AT',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => 'null',
          'attributes' => 
          array (
            'startLine' => 34,
            'endLine' => 34,
            'startTokenPos' => 95,
            'startFilePos' => 926,
            'endTokenPos' => 95,
            'endFilePos' => 929,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 34,
        'endLine' => 34,
        'startColumn' => 5,
        'endColumn' => 35,
      ),
    ),
    'immediateProperties' => 
    array (
      'fillable' => 
      array (
        'declaringClassName' => 'App\\Domain\\Risk\\Models\\RiskAssessment',
        'implementingClassName' => 'App\\Domain\\Risk\\Models\\RiskAssessment',
        'name' => 'fillable',
        'modifiers' => 2,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[\'order_id\', \'customer_id\', \'score\', \'level\', \'decision\', \'factors\']',
          'attributes' => 
          array (
            'startLine' => 36,
            'endLine' => 43,
            'startTokenPos' => 104,
            'startFilePos' => 959,
            'endTokenPos' => 124,
            'endFilePos' => 1081,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 36,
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
        'namespace' => 'App\\Domain\\Risk\\Models',
        'declaringClassName' => 'App\\Domain\\Risk\\Models\\RiskAssessment',
        'implementingClassName' => 'App\\Domain\\Risk\\Models\\RiskAssessment',
        'currentClassName' => 'App\\Domain\\Risk\\Models\\RiskAssessment',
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
            'name' => 'Database\\Factories\\RiskAssessmentFactory',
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
        'namespace' => 'App\\Domain\\Risk\\Models',
        'declaringClassName' => 'App\\Domain\\Risk\\Models\\RiskAssessment',
        'implementingClassName' => 'App\\Domain\\Risk\\Models\\RiskAssessment',
        'currentClassName' => 'App\\Domain\\Risk\\Models\\RiskAssessment',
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
        'namespace' => 'App\\Domain\\Risk\\Models',
        'declaringClassName' => 'App\\Domain\\Risk\\Models\\RiskAssessment',
        'implementingClassName' => 'App\\Domain\\Risk\\Models\\RiskAssessment',
        'currentClassName' => 'App\\Domain\\Risk\\Models\\RiskAssessment',
        'aliasName' => NULL,
      ),
      'customer' => 
      array (
        'name' => 'customer',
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
        'docComment' => '/** @return BelongsTo<Customer, $this> */',
        'startLine' => 68,
        'endLine' => 71,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Domain\\Risk\\Models',
        'declaringClassName' => 'App\\Domain\\Risk\\Models\\RiskAssessment',
        'implementingClassName' => 'App\\Domain\\Risk\\Models\\RiskAssessment',
        'currentClassName' => 'App\\Domain\\Risk\\Models\\RiskAssessment',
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