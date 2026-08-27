<?php declare(strict_types = 1);

// ftm-/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Customer/PaymentMethodController.php
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v6-2.3.3',
   'data' => 
  array (
    0 => 
    array (
      '0fc6b770c0acb9d00f42e53429ae3ad2' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Api\\V1\\Customer',
         'uses' => 
        array (
          'customer' => 'App\\Domain\\Customers\\Models\\Customer',
          'addpaymentmethod' => 'App\\Domain\\Payments\\Actions\\AddPaymentMethod',
          'removepaymentmethod' => 'App\\Domain\\Payments\\Actions\\RemovePaymentMethod',
          'setdefaultpaymentmethod' => 'App\\Domain\\Payments\\Actions\\SetDefaultPaymentMethod',
          'paymentmethodstatus' => 'App\\Domain\\Payments\\Enums\\PaymentMethodStatus',
          'paymentmethod' => 'App\\Domain\\Payments\\Models\\PaymentMethod',
          'resolvesactors' => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          'controller' => 'App\\Http\\Controllers\\Controller',
          'storepaymentmethodrequest' => 'App\\Http\\Requests\\Customer\\StorePaymentMethodRequest',
          'paymentmethodresource' => 'App\\Http\\Resources\\PaymentMethodResource',
          'jsonresponse' => 'Illuminate\\Http\\JsonResponse',
          'request' => 'Illuminate\\Http\\Request',
          'anonymousresourcecollection' => 'Illuminate\\Http\\Resources\\Json\\AnonymousResourceCollection',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Customer\\PaymentMethodController',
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
      'f164fd0fb3830f576bdd2a95e8919f47' => 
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
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Customer\\PaymentMethodController',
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
          0 => '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Customer/PaymentMethodController.php',
          1 => 'App\\Http\\Controllers\\Api\\V1\\Customer\\PaymentMethodController',
          2 => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '91abd729fff873e65fb75257d316ab2d' => 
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
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Customer\\PaymentMethodController',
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
          0 => '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Customer/PaymentMethodController.php',
          1 => 'App\\Http\\Controllers\\Api\\V1\\Customer\\PaymentMethodController',
          2 => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '03664988daa254fc20271d88b5ada6a2' => 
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
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Customer\\PaymentMethodController',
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
          0 => '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Customer/PaymentMethodController.php',
          1 => 'App\\Http\\Controllers\\Api\\V1\\Customer\\PaymentMethodController',
          2 => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '50c5b9052f18b552d181ad5c14f9a99f' => 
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
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Customer\\PaymentMethodController',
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
          0 => '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Customer/PaymentMethodController.php',
          1 => 'App\\Http\\Controllers\\Api\\V1\\Customer\\PaymentMethodController',
          2 => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '35d19a49fbd41391f9558dfa1a831750' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Api\\V1\\Customer',
         'uses' => 
        array (
          'customer' => 'App\\Domain\\Customers\\Models\\Customer',
          'addpaymentmethod' => 'App\\Domain\\Payments\\Actions\\AddPaymentMethod',
          'removepaymentmethod' => 'App\\Domain\\Payments\\Actions\\RemovePaymentMethod',
          'setdefaultpaymentmethod' => 'App\\Domain\\Payments\\Actions\\SetDefaultPaymentMethod',
          'paymentmethodstatus' => 'App\\Domain\\Payments\\Enums\\PaymentMethodStatus',
          'paymentmethod' => 'App\\Domain\\Payments\\Models\\PaymentMethod',
          'resolvesactors' => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          'controller' => 'App\\Http\\Controllers\\Controller',
          'storepaymentmethodrequest' => 'App\\Http\\Requests\\Customer\\StorePaymentMethodRequest',
          'paymentmethodresource' => 'App\\Http\\Resources\\PaymentMethodResource',
          'jsonresponse' => 'Illuminate\\Http\\JsonResponse',
          'request' => 'Illuminate\\Http\\Request',
          'anonymousresourcecollection' => 'Illuminate\\Http\\Resources\\Json\\AnonymousResourceCollection',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Customer\\PaymentMethodController',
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
      'b72b7ffb8d00de42fa182c57f98624e1' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Api\\V1\\Customer',
         'uses' => 
        array (
          'customer' => 'App\\Domain\\Customers\\Models\\Customer',
          'addpaymentmethod' => 'App\\Domain\\Payments\\Actions\\AddPaymentMethod',
          'removepaymentmethod' => 'App\\Domain\\Payments\\Actions\\RemovePaymentMethod',
          'setdefaultpaymentmethod' => 'App\\Domain\\Payments\\Actions\\SetDefaultPaymentMethod',
          'paymentmethodstatus' => 'App\\Domain\\Payments\\Enums\\PaymentMethodStatus',
          'paymentmethod' => 'App\\Domain\\Payments\\Models\\PaymentMethod',
          'resolvesactors' => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          'controller' => 'App\\Http\\Controllers\\Controller',
          'storepaymentmethodrequest' => 'App\\Http\\Requests\\Customer\\StorePaymentMethodRequest',
          'paymentmethodresource' => 'App\\Http\\Resources\\PaymentMethodResource',
          'jsonresponse' => 'Illuminate\\Http\\JsonResponse',
          'request' => 'Illuminate\\Http\\Request',
          'anonymousresourcecollection' => 'Illuminate\\Http\\Resources\\Json\\AnonymousResourceCollection',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Customer\\PaymentMethodController',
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
      '9fa7b1d35bcb4fe3b388a6c69e9b17fa' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Api\\V1\\Customer',
         'uses' => 
        array (
          'customer' => 'App\\Domain\\Customers\\Models\\Customer',
          'addpaymentmethod' => 'App\\Domain\\Payments\\Actions\\AddPaymentMethod',
          'removepaymentmethod' => 'App\\Domain\\Payments\\Actions\\RemovePaymentMethod',
          'setdefaultpaymentmethod' => 'App\\Domain\\Payments\\Actions\\SetDefaultPaymentMethod',
          'paymentmethodstatus' => 'App\\Domain\\Payments\\Enums\\PaymentMethodStatus',
          'paymentmethod' => 'App\\Domain\\Payments\\Models\\PaymentMethod',
          'resolvesactors' => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          'controller' => 'App\\Http\\Controllers\\Controller',
          'storepaymentmethodrequest' => 'App\\Http\\Requests\\Customer\\StorePaymentMethodRequest',
          'paymentmethodresource' => 'App\\Http\\Resources\\PaymentMethodResource',
          'jsonresponse' => 'Illuminate\\Http\\JsonResponse',
          'request' => 'Illuminate\\Http\\Request',
          'anonymousresourcecollection' => 'Illuminate\\Http\\Resources\\Json\\AnonymousResourceCollection',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Customer\\PaymentMethodController',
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
      '4697ed5e76e7a0152669244bf20ecfe5' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Api\\V1\\Customer',
         'uses' => 
        array (
          'customer' => 'App\\Domain\\Customers\\Models\\Customer',
          'addpaymentmethod' => 'App\\Domain\\Payments\\Actions\\AddPaymentMethod',
          'removepaymentmethod' => 'App\\Domain\\Payments\\Actions\\RemovePaymentMethod',
          'setdefaultpaymentmethod' => 'App\\Domain\\Payments\\Actions\\SetDefaultPaymentMethod',
          'paymentmethodstatus' => 'App\\Domain\\Payments\\Enums\\PaymentMethodStatus',
          'paymentmethod' => 'App\\Domain\\Payments\\Models\\PaymentMethod',
          'resolvesactors' => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          'controller' => 'App\\Http\\Controllers\\Controller',
          'storepaymentmethodrequest' => 'App\\Http\\Requests\\Customer\\StorePaymentMethodRequest',
          'paymentmethodresource' => 'App\\Http\\Resources\\PaymentMethodResource',
          'jsonresponse' => 'Illuminate\\Http\\JsonResponse',
          'request' => 'Illuminate\\Http\\Request',
          'anonymousresourcecollection' => 'Illuminate\\Http\\Resources\\Json\\AnonymousResourceCollection',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Customer\\PaymentMethodController',
         'functionName' => 'setDefault',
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
      '52d20ba8954c43b957f9ca920fb7c1ed' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Http\\Controllers\\Api\\V1\\Customer',
         'uses' => 
        array (
          'customer' => 'App\\Domain\\Customers\\Models\\Customer',
          'addpaymentmethod' => 'App\\Domain\\Payments\\Actions\\AddPaymentMethod',
          'removepaymentmethod' => 'App\\Domain\\Payments\\Actions\\RemovePaymentMethod',
          'setdefaultpaymentmethod' => 'App\\Domain\\Payments\\Actions\\SetDefaultPaymentMethod',
          'paymentmethodstatus' => 'App\\Domain\\Payments\\Enums\\PaymentMethodStatus',
          'paymentmethod' => 'App\\Domain\\Payments\\Models\\PaymentMethod',
          'resolvesactors' => 'App\\Http\\Controllers\\Concerns\\ResolvesActors',
          'controller' => 'App\\Http\\Controllers\\Controller',
          'storepaymentmethodrequest' => 'App\\Http\\Requests\\Customer\\StorePaymentMethodRequest',
          'paymentmethodresource' => 'App\\Http\\Resources\\PaymentMethodResource',
          'jsonresponse' => 'Illuminate\\Http\\JsonResponse',
          'request' => 'Illuminate\\Http\\Request',
          'anonymousresourcecollection' => 'Illuminate\\Http\\Resources\\Json\\AnonymousResourceCollection',
        ),
         'className' => 'App\\Http\\Controllers\\Api\\V1\\Customer\\PaymentMethodController',
         'functionName' => 'findMethod',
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
      '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Api/V1/Customer/PaymentMethodController.php' => '981a4be9318a9bdaabac642cde3151d7ef29ba7e33bb49a1021c446c4185e62d',
      '/home/miguelsapalo/payparcel/backend/app/Http/Controllers/Concerns/ResolvesActors.php' => '8a3059f26685ce4c60116d0805551759b763ca7f4adbce302602f70b7b1c650f',
    ),
  ),
));