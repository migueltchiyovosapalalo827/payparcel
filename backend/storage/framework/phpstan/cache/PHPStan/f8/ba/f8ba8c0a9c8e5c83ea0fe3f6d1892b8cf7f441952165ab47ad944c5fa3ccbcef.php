<?php declare(strict_types = 1);

// ftm-/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Merchant/UserController.php
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v6-2.3.3',
   'data' => 
  array (
    0 => 
    array (
      '3fe1a3e74db82f5a279459ac34c79cb7' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Api\\V1\\Merchant',
         'uses' => 
        array (
          'createmerchantuser' => 'App\\Domain\\Merchants\\Actions\\CreateMerchantUser',
          'merchantuserrole' => 'App\\Domain\\Merchants\\Enums\\MerchantUserRole',
          'merchantuser' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
          'businessruleexception' => 'App\\Domain\\Shared\\Exceptions\\BusinessRuleException',
          'resolvesactors' => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          'controller' => 'App\\Http\\Controllers\\Controller',
          'merchantuserresource' => 'App\\Http\\Resources\\MerchantUserResource',
          'jsonresponse' => 'Illuminate\\Http\\JsonResponse',
          'request' => 'Illuminate\\Http\\Request',
          'anonymousresourcecollection' => 'Illuminate\\Http\\Resources\\Json\\AnonymousResourceCollection',
          'rule' => 'Illuminate\\Validation\\Rule',
          'password' => 'Illuminate\\Validation\\Rules\\Password',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Merchant\\UserController',
         'functionName' => NULL,
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      '50eb72f531d0a005e4a3b2e9ed063448' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Concerns',
         'uses' => 
        array (
          'user' => 'App\\Domain\\Auth\\Models\\User',
          'customer' => 'App\\Domain\\Customers\\Models\\Customer',
          'merchantuser' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
          'authorizationexception' => 'Illuminate\\Auth\\Access\\AuthorizationException',
          'request' => 'Illuminate\\Http\\Request',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Merchant\\UserController',
         'functionName' => NULL,
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Merchant/UserController.php',
          1 => 'App\\Http\\Controllers\\Api\\V1\\Merchant\\UserController',
          2 => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          3 => NULL,
          4 => NULL,
        ),
      )),
      'c57d53066c686c541d0fd63bd1161c5d' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Concerns',
         'uses' => 
        array (
          'user' => 'App\\Domain\\Auth\\Models\\User',
          'customer' => 'App\\Domain\\Customers\\Models\\Customer',
          'merchantuser' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
          'authorizationexception' => 'Illuminate\\Auth\\Access\\AuthorizationException',
          'request' => 'Illuminate\\Http\\Request',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Merchant\\UserController',
         'functionName' => 'currentUser',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Merchant/UserController.php',
          1 => 'App\\Http\\Controllers\\Api\\V1\\Merchant\\UserController',
          2 => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          3 => NULL,
          4 => NULL,
        ),
      )),
      'f2683492f6a978997f5646be57645ff5' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Concerns',
         'uses' => 
        array (
          'user' => 'App\\Domain\\Auth\\Models\\User',
          'customer' => 'App\\Domain\\Customers\\Models\\Customer',
          'merchantuser' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
          'authorizationexception' => 'Illuminate\\Auth\\Access\\AuthorizationException',
          'request' => 'Illuminate\\Http\\Request',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Merchant\\UserController',
         'functionName' => 'currentCustomer',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Merchant/UserController.php',
          1 => 'App\\Http\\Controllers\\Api\\V1\\Merchant\\UserController',
          2 => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '13d17900212724719a46b1cc8fa437e9' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Concerns',
         'uses' => 
        array (
          'user' => 'App\\Domain\\Auth\\Models\\User',
          'customer' => 'App\\Domain\\Customers\\Models\\Customer',
          'merchantuser' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
          'authorizationexception' => 'Illuminate\\Auth\\Access\\AuthorizationException',
          'request' => 'Illuminate\\Http\\Request',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Merchant\\UserController',
         'functionName' => 'currentMerchantUser',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
         'traitData' => 
        array (
          0 => '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Merchant/UserController.php',
          1 => 'App\\Http\\Controllers\\Api\\V1\\Merchant\\UserController',
          2 => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          3 => NULL,
          4 => NULL,
        ),
      )),
      'de62a5ca93699f4d392a2a587441431c' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Api\\V1\\Merchant',
         'uses' => 
        array (
          'createmerchantuser' => 'App\\Domain\\Merchants\\Actions\\CreateMerchantUser',
          'merchantuserrole' => 'App\\Domain\\Merchants\\Enums\\MerchantUserRole',
          'merchantuser' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
          'businessruleexception' => 'App\\Domain\\Shared\\Exceptions\\BusinessRuleException',
          'resolvesactors' => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          'controller' => 'App\\Http\\Controllers\\Controller',
          'merchantuserresource' => 'App\\Http\\Resources\\MerchantUserResource',
          'jsonresponse' => 'Illuminate\\Http\\JsonResponse',
          'request' => 'Illuminate\\Http\\Request',
          'anonymousresourcecollection' => 'Illuminate\\Http\\Resources\\Json\\AnonymousResourceCollection',
          'rule' => 'Illuminate\\Validation\\Rule',
          'password' => 'Illuminate\\Validation\\Rules\\Password',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Merchant\\UserController',
         'functionName' => 'index',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      'ed41854b477e30c0441fc9badc1f6604' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Api\\V1\\Merchant',
         'uses' => 
        array (
          'createmerchantuser' => 'App\\Domain\\Merchants\\Actions\\CreateMerchantUser',
          'merchantuserrole' => 'App\\Domain\\Merchants\\Enums\\MerchantUserRole',
          'merchantuser' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
          'businessruleexception' => 'App\\Domain\\Shared\\Exceptions\\BusinessRuleException',
          'resolvesactors' => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          'controller' => 'App\\Http\\Controllers\\Controller',
          'merchantuserresource' => 'App\\Http\\Resources\\MerchantUserResource',
          'jsonresponse' => 'Illuminate\\Http\\JsonResponse',
          'request' => 'Illuminate\\Http\\Request',
          'anonymousresourcecollection' => 'Illuminate\\Http\\Resources\\Json\\AnonymousResourceCollection',
          'rule' => 'Illuminate\\Validation\\Rule',
          'password' => 'Illuminate\\Validation\\Rules\\Password',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Merchant\\UserController',
         'functionName' => 'store',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      '0a32ba84af86152f15b657c67384013c' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Api\\V1\\Merchant',
         'uses' => 
        array (
          'createmerchantuser' => 'App\\Domain\\Merchants\\Actions\\CreateMerchantUser',
          'merchantuserrole' => 'App\\Domain\\Merchants\\Enums\\MerchantUserRole',
          'merchantuser' => 'App\\Domain\\Merchants\\Models\\MerchantUser',
          'businessruleexception' => 'App\\Domain\\Shared\\Exceptions\\BusinessRuleException',
          'resolvesactors' => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          'controller' => 'App\\Http\\Controllers\\Controller',
          'merchantuserresource' => 'App\\Http\\Resources\\MerchantUserResource',
          'jsonresponse' => 'Illuminate\\Http\\JsonResponse',
          'request' => 'Illuminate\\Http\\Request',
          'anonymousresourcecollection' => 'Illuminate\\Http\\Resources\\Json\\AnonymousResourceCollection',
          'rule' => 'Illuminate\\Validation\\Rule',
          'password' => 'Illuminate\\Validation\\Rules\\Password',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Merchant\\UserController',
         'functionName' => 'destroy',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
    ),
    1 => 
    array (
      '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Merchant/UserController.php' => 'af7376fd2ed233bd72e29c27ea7c6150dbca6f4bdf45f5a2593c3da5842fc885',
      '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Concerns/ResolvesActors.php' => '8a3059f26685ce4c60116d0805551759b763ca7f4adbce302602f70b7b1c650f',
    ),
  ),
));