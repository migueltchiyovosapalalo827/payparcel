<?php declare(strict_types = 1);

// osfsl-/home/miguelsapalo/payparcel/backend/vendor/composer/../ramsey/uuid/src/DeprecatedUuidMethodsTrait.php-PHPStan\BetterReflection\Reflection\ReflectionClass-Ramsey\Uuid\DeprecatedUuidMethodsTrait
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-dad29339f1944093e857ca6241070dfdb9db459ed3df045898378fada8d98343-8.4.24-6.70.0.3',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'filename' => '/home/miguelsapalo/payparcel/backend/vendor/composer/../ramsey/uuid/src/DeprecatedUuidMethodsTrait.php',
      ),
    ),
    'namespace' => 'Ramsey\\Uuid',
    'name' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
    'shortName' => 'DeprecatedUuidMethodsTrait',
    'isInterface' => false,
    'isTrait' => true,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * This trait encapsulates deprecated methods for ramsey/uuid; this trait and its methods will be removed in ramsey/uuid 5.0.0.
 *
 * @deprecated This trait and its methods will be removed in ramsey/uuid 5.0.0.
 *
 * @immutable
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 36,
    'endLine' => 326,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => NULL,
    'implementsClassNames' => 
    array (
    ),
    'traitClassNames' => 
    array (
    ),
    'immediateConstants' => 
    array (
    ),
    'immediateProperties' => 
    array (
    ),
    'immediateMethods' => 
    array (
      'getClockSeqHiAndReserved' => 
      array (
        'name' => 'getClockSeqHiAndReserved',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @deprecated Use {@see UuidInterface::getFields()} to get a {@see \\Ramsey\\Uuid\\Fields\\FieldsInterface} instance.
 *     If it is a {@see \\Ramsey\\Uuid\\Rfc4122\\FieldsInterface} instance, you may call
 *     {@see \\Ramsey\\Uuid\\Rfc4122\\FieldsInterface::getClockSeqHiAndReserved()} and use the arbitrary-precision math
 *     library of your choice to convert it to a string integer.
 */',
        'startLine' => 44,
        'endLine' => 47,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'implementingClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'currentClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'aliasName' => NULL,
      ),
      'getClockSeqHiAndReservedHex' => 
      array (
        'name' => 'getClockSeqHiAndReservedHex',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @deprecated Use {@see UuidInterface::getFields()} to get a {@see \\Ramsey\\Uuid\\Fields\\FieldsInterface} instance.
 *     If it is a {@see \\Ramsey\\Uuid\\Rfc4122\\FieldsInterface} instance, you may call
 *     {@see \\Ramsey\\Uuid\\Rfc4122\\FieldsInterface::getClockSeqHiAndReserved()}.
 */',
        'startLine' => 54,
        'endLine' => 57,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'implementingClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'currentClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'aliasName' => NULL,
      ),
      'getClockSeqLow' => 
      array (
        'name' => 'getClockSeqLow',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @deprecated Use {@see UuidInterface::getFields()} to get a {@see \\Ramsey\\Uuid\\Fields\\FieldsInterface} instance.
 *     If it is a {@see \\Ramsey\\Uuid\\Rfc4122\\FieldsInterface} instance, you may call
 *     {@see \\Ramsey\\Uuid\\Rfc4122\\FieldsInterface::getClockSeqLow()} and use the arbitrary-precision math library of
 *     your choice to convert it to a string integer.
 */',
        'startLine' => 65,
        'endLine' => 68,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'implementingClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'currentClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'aliasName' => NULL,
      ),
      'getClockSeqLowHex' => 
      array (
        'name' => 'getClockSeqLowHex',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @deprecated Use {@see UuidInterface::getFields()} to get a {@see \\Ramsey\\Uuid\\Fields\\FieldsInterface} instance.
 *     If it is a {@see \\Ramsey\\Uuid\\Rfc4122\\FieldsInterface} instance, you may call
 *     {@see \\Ramsey\\Uuid\\Rfc4122\\FieldsInterface::getClockSeqLow()}.
 */',
        'startLine' => 75,
        'endLine' => 78,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'implementingClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'currentClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'aliasName' => NULL,
      ),
      'getClockSequence' => 
      array (
        'name' => 'getClockSequence',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @deprecated Use {@see UuidInterface::getFields()} to get a {@see \\Ramsey\\Uuid\\Fields\\FieldsInterface} instance.
 *     If it is a {@see \\Ramsey\\Uuid\\Rfc4122\\FieldsInterface} instance, you may call
 *     {@see \\Ramsey\\Uuid\\Rfc4122\\FieldsInterface::getClockSeq()} and use the arbitrary-precision math library of
 *     your choice to convert it to a string integer.
 */',
        'startLine' => 86,
        'endLine' => 89,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'implementingClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'currentClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'aliasName' => NULL,
      ),
      'getClockSequenceHex' => 
      array (
        'name' => 'getClockSequenceHex',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @deprecated Use {@see UuidInterface::getFields()} to get a {@see \\Ramsey\\Uuid\\Fields\\FieldsInterface} instance.
 *     If it is a {@see \\Ramsey\\Uuid\\Rfc4122\\FieldsInterface} instance, you may call
 *     {@see \\Ramsey\\Uuid\\Rfc4122\\FieldsInterface::getClockSeq()}.
 */',
        'startLine' => 96,
        'endLine' => 99,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'implementingClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'currentClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'aliasName' => NULL,
      ),
      'getNumberConverter' => 
      array (
        'name' => 'getNumberConverter',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Ramsey\\Uuid\\Converter\\NumberConverterInterface',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @deprecated This method will be removed in 5.0.0. There is no alternative recommendation, so plan accordingly.
 */',
        'startLine' => 104,
        'endLine' => 107,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'implementingClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'currentClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'aliasName' => NULL,
      ),
      'getDateTime' => 
      array (
        'name' => 'getDateTime',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'DateTimeInterface',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @deprecated In ramsey/uuid version 5.0.0, this will be removed. It is available at {@see UuidV1::getDateTime()}.
 *
 * @return DateTimeImmutable An immutable instance of DateTimeInterface
 *
 * @throws UnsupportedOperationException if UUID is not time-based
 * @throws DateTimeException if DateTime throws an exception/error
 */',
        'startLine' => 117,
        'endLine' => 135,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'implementingClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'currentClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'aliasName' => NULL,
      ),
      'getFieldsHex' => 
      array (
        'name' => 'getFieldsHex',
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
        'docComment' => '/**
 * @deprecated Use {@see UuidInterface::getFields()} to get a {@see \\Ramsey\\Uuid\\Fields\\FieldsInterface} instance.
 *
 * @return string[]
 */',
        'startLine' => 142,
        'endLine' => 152,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'implementingClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'currentClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'aliasName' => NULL,
      ),
      'getLeastSignificantBits' => 
      array (
        'name' => 'getLeastSignificantBits',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @deprecated This method will be removed in 5.0.0. There is no direct alternative, but the same information may be
 *     obtained by splitting in half the value returned by {@see UuidInterface::getHex()}.
 */',
        'startLine' => 158,
        'endLine' => 163,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'implementingClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'currentClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'aliasName' => NULL,
      ),
      'getLeastSignificantBitsHex' => 
      array (
        'name' => 'getLeastSignificantBitsHex',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @deprecated This method will be removed in 5.0.0. There is no direct alternative, but the same information may be
 *     obtained by splitting in half the value returned by {@see UuidInterface::getHex()}.
 */',
        'startLine' => 169,
        'endLine' => 172,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'implementingClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'currentClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'aliasName' => NULL,
      ),
      'getMostSignificantBits' => 
      array (
        'name' => 'getMostSignificantBits',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @deprecated This method will be removed in 5.0.0. There is no direct alternative, but the same information may be
 *     obtained by splitting in half the value returned by {@see UuidInterface::getHex()}.
 */',
        'startLine' => 178,
        'endLine' => 183,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'implementingClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'currentClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'aliasName' => NULL,
      ),
      'getMostSignificantBitsHex' => 
      array (
        'name' => 'getMostSignificantBitsHex',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @deprecated This method will be removed in 5.0.0. There is no direct alternative, but the same information may be
 *     obtained by splitting in half the value returned by {@see UuidInterface::getHex()}.
 */',
        'startLine' => 189,
        'endLine' => 192,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'implementingClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'currentClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'aliasName' => NULL,
      ),
      'getNode' => 
      array (
        'name' => 'getNode',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @deprecated Use {@see UuidInterface::getFields()} to get a {@see \\Ramsey\\Uuid\\Fields\\FieldsInterface} instance.
 *     If it is a {@see \\Ramsey\\Uuid\\Rfc4122\\FieldsInterface} instance, you may call
 *     {@see \\Ramsey\\Uuid\\Rfc4122\\FieldsInterface::getNode()} and use the arbitrary-precision math library of your
 *     choice to convert it to a string integer.
 */',
        'startLine' => 200,
        'endLine' => 203,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'implementingClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'currentClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'aliasName' => NULL,
      ),
      'getNodeHex' => 
      array (
        'name' => 'getNodeHex',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @deprecated Use {@see UuidInterface::getFields()} to get a {@see \\Ramsey\\Uuid\\Fields\\FieldsInterface} instance.
 *     If it is a {@see \\Ramsey\\Uuid\\Rfc4122\\FieldsInterface} instance, you may call
 *     {@see \\Ramsey\\Uuid\\Rfc4122\\FieldsInterface::getNode()}.
 */',
        'startLine' => 210,
        'endLine' => 213,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'implementingClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'currentClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'aliasName' => NULL,
      ),
      'getTimeHiAndVersion' => 
      array (
        'name' => 'getTimeHiAndVersion',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @deprecated Use {@see UuidInterface::getFields()} to get a {@see \\Ramsey\\Uuid\\Fields\\FieldsInterface} instance.
 *     If it is a {@see \\Ramsey\\Uuid\\Rfc4122\\FieldsInterface} instance, you may call
 *     {@see \\Ramsey\\Uuid\\Rfc4122\\FieldsInterface::getTimeHiAndVersion()} and use the arbitrary-precision math
 *     library of your choice to convert it to a string integer.
 */',
        'startLine' => 221,
        'endLine' => 224,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'implementingClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'currentClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'aliasName' => NULL,
      ),
      'getTimeHiAndVersionHex' => 
      array (
        'name' => 'getTimeHiAndVersionHex',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @deprecated Use {@see UuidInterface::getFields()} to get a {@see \\Ramsey\\Uuid\\Fields\\FieldsInterface} instance.
 *     If it is a {@see \\Ramsey\\Uuid\\Rfc4122\\FieldsInterface} instance, you may call
 *     {@see \\Ramsey\\Uuid\\Rfc4122\\FieldsInterface::getTimeHiAndVersion()}.
 */',
        'startLine' => 231,
        'endLine' => 234,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'implementingClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'currentClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'aliasName' => NULL,
      ),
      'getTimeLow' => 
      array (
        'name' => 'getTimeLow',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @deprecated Use {@see UuidInterface::getFields()} to get a {@see \\Ramsey\\Uuid\\Fields\\FieldsInterface} instance.
 *     If it is a {@see \\Ramsey\\Uuid\\Rfc4122\\FieldsInterface} instance, you may call
 *     {@see \\Ramsey\\Uuid\\Rfc4122\\FieldsInterface::getTimeLow()} and use the arbitrary-precision math library of
 *     your choice to convert it to a string integer.
 */',
        'startLine' => 242,
        'endLine' => 245,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'implementingClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'currentClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'aliasName' => NULL,
      ),
      'getTimeLowHex' => 
      array (
        'name' => 'getTimeLowHex',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @deprecated Use {@see UuidInterface::getFields()} to get a {@see \\Ramsey\\Uuid\\Fields\\FieldsInterface} instance.
 *     If it is a {@see \\Ramsey\\Uuid\\Rfc4122\\FieldsInterface} instance, you may call
 *     {@see \\Ramsey\\Uuid\\Rfc4122\\FieldsInterface::getTimeLow()}.
 */',
        'startLine' => 252,
        'endLine' => 255,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'implementingClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'currentClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'aliasName' => NULL,
      ),
      'getTimeMid' => 
      array (
        'name' => 'getTimeMid',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @deprecated Use {@see UuidInterface::getFields()} to get a {@see \\Ramsey\\Uuid\\Fields\\FieldsInterface} instance.
 *     If it is a {@see \\Ramsey\\Uuid\\Rfc4122\\FieldsInterface} instance, you may call
 *     {@see \\Ramsey\\Uuid\\Rfc4122\\FieldsInterface::getTimeMid()} and use the arbitrary-precision math library of
 *     your choice to convert it to a string integer.
 */',
        'startLine' => 263,
        'endLine' => 266,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'implementingClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'currentClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'aliasName' => NULL,
      ),
      'getTimeMidHex' => 
      array (
        'name' => 'getTimeMidHex',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @deprecated Use {@see UuidInterface::getFields()} to get a {@see \\Ramsey\\Uuid\\Fields\\FieldsInterface} instance.
 *     If it is a {@see \\Ramsey\\Uuid\\Rfc4122\\FieldsInterface} instance, you may call
 *     {@see \\Ramsey\\Uuid\\Rfc4122\\FieldsInterface::getTimeMid()}.
 */',
        'startLine' => 273,
        'endLine' => 276,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'implementingClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'currentClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'aliasName' => NULL,
      ),
      'getTimestamp' => 
      array (
        'name' => 'getTimestamp',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @deprecated Use {@see UuidInterface::getFields()} to get a {@see \\Ramsey\\Uuid\\Fields\\FieldsInterface} instance.
 *     If it is a {@see \\Ramsey\\Uuid\\Rfc4122\\FieldsInterface} instance, you may call
 *     {@see \\Ramsey\\Uuid\\Rfc4122\\FieldsInterface::getTimestamp()} and use the arbitrary-precision math library of
 *     your choice to convert it to a string integer.
 */',
        'startLine' => 284,
        'endLine' => 291,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'implementingClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'currentClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'aliasName' => NULL,
      ),
      'getTimestampHex' => 
      array (
        'name' => 'getTimestampHex',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @deprecated Use {@see UuidInterface::getFields()} to get a {@see \\Ramsey\\Uuid\\Fields\\FieldsInterface} instance.
 *     If it is a {@see \\Ramsey\\Uuid\\Rfc4122\\FieldsInterface} instance, you may call
 *     {@see \\Ramsey\\Uuid\\Rfc4122\\FieldsInterface::getTimestamp()}.
 */',
        'startLine' => 298,
        'endLine' => 305,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'implementingClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'currentClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'aliasName' => NULL,
      ),
      'getVariant' => 
      array (
        'name' => 'getVariant',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionUnionType',
          'data' => 
          array (
            'types' => 
            array (
              0 => 
              array (
                'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                'data' => 
                array (
                  'name' => 'int',
                  'isIdentifier' => true,
                ),
              ),
              1 => 
              array (
                'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                'data' => 
                array (
                  'name' => 'null',
                  'isIdentifier' => true,
                ),
              ),
            ),
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @deprecated Use {@see UuidInterface::getFields()} to get a {@see \\Ramsey\\Uuid\\Fields\\FieldsInterface} instance.
 *     If it is a {@see \\Ramsey\\Uuid\\Rfc4122\\FieldsInterface} instance, you may call
 *     {@see \\Ramsey\\Uuid\\Rfc4122\\FieldsInterface::getVariant()}.
 */',
        'startLine' => 312,
        'endLine' => 315,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'implementingClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'currentClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'aliasName' => NULL,
      ),
      'getVersion' => 
      array (
        'name' => 'getVersion',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionUnionType',
          'data' => 
          array (
            'types' => 
            array (
              0 => 
              array (
                'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                'data' => 
                array (
                  'name' => 'int',
                  'isIdentifier' => true,
                ),
              ),
              1 => 
              array (
                'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                'data' => 
                array (
                  'name' => 'null',
                  'isIdentifier' => true,
                ),
              ),
            ),
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @deprecated Use {@see UuidInterface::getFields()} to get a {@see \\Ramsey\\Uuid\\Fields\\FieldsInterface} instance.
 *     If it is a {@see \\Ramsey\\Uuid\\Rfc4122\\FieldsInterface} instance, you may call
 *     {@see \\Ramsey\\Uuid\\Rfc4122\\FieldsInterface::getVersion()}.
 */',
        'startLine' => 322,
        'endLine' => 325,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Ramsey\\Uuid',
        'declaringClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'implementingClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
        'currentClassName' => 'Ramsey\\Uuid\\DeprecatedUuidMethodsTrait',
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