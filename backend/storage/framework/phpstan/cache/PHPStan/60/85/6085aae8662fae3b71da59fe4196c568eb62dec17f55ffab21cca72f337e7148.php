<?php declare(strict_types = 1);

// ftm-/home/miguelsapalo/payparcel/backend/app/Domain/Payments/Actions/ProcessProviderWebhook.php
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v6-2.3.3',
   'data' => 
  array (
    0 => 
    array (
      '5c6275fed66ad1cf95c23dedcc34e261' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Domain\\Payments\\Actions',
         'uses' => 
        array (
          'paymentstatus' => 'App\\Domain\\Payments\\Enums\\PaymentStatus',
          'webhookstatus' => 'App\\Domain\\Payments\\Enums\\WebhookStatus',
          'webhookrejectedexception' => 'App\\Domain\\Payments\\Exceptions\\WebhookRejectedException',
          'payment' => 'App\\Domain\\Payments\\Models\\Payment',
          'webhook' => 'App\\Domain\\Payments\\Models\\Webhook',
          'paymentproviderinterface' => 'App\\Domain\\Payments\\Providers\\PaymentProviderInterface',
          'completerefund' => 'App\\Domain\\Refunds\\Actions\\CompleteRefund',
          'failrefund' => 'App\\Domain\\Refunds\\Actions\\FailRefund',
          'refundstatus' => 'App\\Domain\\Refunds\\Enums\\RefundStatus',
          'refund' => 'App\\Domain\\Refunds\\Models\\Refund',
          'carbonimmutable' => 'Carbon\\CarbonImmutable',
          'uniqueconstraintviolationexception' => 'Illuminate\\Database\\UniqueConstraintViolationException',
          'throwable' => 'Throwable',
        ),
         'className' => 'App\\Domain\\Payments\\Actions\\ProcessProviderWebhook',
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
      '96a644b61759064ee0411ecd9b477eb0' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Domain\\Payments\\Actions',
         'uses' => 
        array (
          'paymentstatus' => 'App\\Domain\\Payments\\Enums\\PaymentStatus',
          'webhookstatus' => 'App\\Domain\\Payments\\Enums\\WebhookStatus',
          'webhookrejectedexception' => 'App\\Domain\\Payments\\Exceptions\\WebhookRejectedException',
          'payment' => 'App\\Domain\\Payments\\Models\\Payment',
          'webhook' => 'App\\Domain\\Payments\\Models\\Webhook',
          'paymentproviderinterface' => 'App\\Domain\\Payments\\Providers\\PaymentProviderInterface',
          'completerefund' => 'App\\Domain\\Refunds\\Actions\\CompleteRefund',
          'failrefund' => 'App\\Domain\\Refunds\\Actions\\FailRefund',
          'refundstatus' => 'App\\Domain\\Refunds\\Enums\\RefundStatus',
          'refund' => 'App\\Domain\\Refunds\\Models\\Refund',
          'carbonimmutable' => 'Carbon\\CarbonImmutable',
          'uniqueconstraintviolationexception' => 'Illuminate\\Database\\UniqueConstraintViolationException',
          'throwable' => 'Throwable',
        ),
         'className' => 'App\\Domain\\Payments\\Actions\\ProcessProviderWebhook',
         'functionName' => '__construct',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'App\\Domain\\Payments\\Actions',
           'uses' => 
          array (
            'paymentstatus' => 'App\\Domain\\Payments\\Enums\\PaymentStatus',
            'webhookstatus' => 'App\\Domain\\Payments\\Enums\\WebhookStatus',
            'webhookrejectedexception' => 'App\\Domain\\Payments\\Exceptions\\WebhookRejectedException',
            'payment' => 'App\\Domain\\Payments\\Models\\Payment',
            'webhook' => 'App\\Domain\\Payments\\Models\\Webhook',
            'paymentproviderinterface' => 'App\\Domain\\Payments\\Providers\\PaymentProviderInterface',
            'completerefund' => 'App\\Domain\\Refunds\\Actions\\CompleteRefund',
            'failrefund' => 'App\\Domain\\Refunds\\Actions\\FailRefund',
            'refundstatus' => 'App\\Domain\\Refunds\\Enums\\RefundStatus',
            'refund' => 'App\\Domain\\Refunds\\Models\\Refund',
            'carbonimmutable' => 'Carbon\\CarbonImmutable',
            'uniqueconstraintviolationexception' => 'Illuminate\\Database\\UniqueConstraintViolationException',
            'throwable' => 'Throwable',
          ),
           'className' => 'App\\Domain\\Payments\\Actions\\ProcessProviderWebhook',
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
      'f4bcc48bcbcac19718b23cef88f3574a' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Domain\\Payments\\Actions',
         'uses' => 
        array (
          'paymentstatus' => 'App\\Domain\\Payments\\Enums\\PaymentStatus',
          'webhookstatus' => 'App\\Domain\\Payments\\Enums\\WebhookStatus',
          'webhookrejectedexception' => 'App\\Domain\\Payments\\Exceptions\\WebhookRejectedException',
          'payment' => 'App\\Domain\\Payments\\Models\\Payment',
          'webhook' => 'App\\Domain\\Payments\\Models\\Webhook',
          'paymentproviderinterface' => 'App\\Domain\\Payments\\Providers\\PaymentProviderInterface',
          'completerefund' => 'App\\Domain\\Refunds\\Actions\\CompleteRefund',
          'failrefund' => 'App\\Domain\\Refunds\\Actions\\FailRefund',
          'refundstatus' => 'App\\Domain\\Refunds\\Enums\\RefundStatus',
          'refund' => 'App\\Domain\\Refunds\\Models\\Refund',
          'carbonimmutable' => 'Carbon\\CarbonImmutable',
          'uniqueconstraintviolationexception' => 'Illuminate\\Database\\UniqueConstraintViolationException',
          'throwable' => 'Throwable',
        ),
         'className' => 'App\\Domain\\Payments\\Actions\\ProcessProviderWebhook',
         'functionName' => 'handle',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'App\\Domain\\Payments\\Actions',
           'uses' => 
          array (
            'paymentstatus' => 'App\\Domain\\Payments\\Enums\\PaymentStatus',
            'webhookstatus' => 'App\\Domain\\Payments\\Enums\\WebhookStatus',
            'webhookrejectedexception' => 'App\\Domain\\Payments\\Exceptions\\WebhookRejectedException',
            'payment' => 'App\\Domain\\Payments\\Models\\Payment',
            'webhook' => 'App\\Domain\\Payments\\Models\\Webhook',
            'paymentproviderinterface' => 'App\\Domain\\Payments\\Providers\\PaymentProviderInterface',
            'completerefund' => 'App\\Domain\\Refunds\\Actions\\CompleteRefund',
            'failrefund' => 'App\\Domain\\Refunds\\Actions\\FailRefund',
            'refundstatus' => 'App\\Domain\\Refunds\\Enums\\RefundStatus',
            'refund' => 'App\\Domain\\Refunds\\Models\\Refund',
            'carbonimmutable' => 'Carbon\\CarbonImmutable',
            'uniqueconstraintviolationexception' => 'Illuminate\\Database\\UniqueConstraintViolationException',
            'throwable' => 'Throwable',
          ),
           'className' => 'App\\Domain\\Payments\\Actions\\ProcessProviderWebhook',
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
      '60ffd47aa2e63e2849ed7fa691fbf8cb' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Domain\\Payments\\Actions',
         'uses' => 
        array (
          'paymentstatus' => 'App\\Domain\\Payments\\Enums\\PaymentStatus',
          'webhookstatus' => 'App\\Domain\\Payments\\Enums\\WebhookStatus',
          'webhookrejectedexception' => 'App\\Domain\\Payments\\Exceptions\\WebhookRejectedException',
          'payment' => 'App\\Domain\\Payments\\Models\\Payment',
          'webhook' => 'App\\Domain\\Payments\\Models\\Webhook',
          'paymentproviderinterface' => 'App\\Domain\\Payments\\Providers\\PaymentProviderInterface',
          'completerefund' => 'App\\Domain\\Refunds\\Actions\\CompleteRefund',
          'failrefund' => 'App\\Domain\\Refunds\\Actions\\FailRefund',
          'refundstatus' => 'App\\Domain\\Refunds\\Enums\\RefundStatus',
          'refund' => 'App\\Domain\\Refunds\\Models\\Refund',
          'carbonimmutable' => 'Carbon\\CarbonImmutable',
          'uniqueconstraintviolationexception' => 'Illuminate\\Database\\UniqueConstraintViolationException',
          'throwable' => 'Throwable',
        ),
         'className' => 'App\\Domain\\Payments\\Actions\\ProcessProviderWebhook',
         'functionName' => 'process',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'App\\Domain\\Payments\\Actions',
           'uses' => 
          array (
            'paymentstatus' => 'App\\Domain\\Payments\\Enums\\PaymentStatus',
            'webhookstatus' => 'App\\Domain\\Payments\\Enums\\WebhookStatus',
            'webhookrejectedexception' => 'App\\Domain\\Payments\\Exceptions\\WebhookRejectedException',
            'payment' => 'App\\Domain\\Payments\\Models\\Payment',
            'webhook' => 'App\\Domain\\Payments\\Models\\Webhook',
            'paymentproviderinterface' => 'App\\Domain\\Payments\\Providers\\PaymentProviderInterface',
            'completerefund' => 'App\\Domain\\Refunds\\Actions\\CompleteRefund',
            'failrefund' => 'App\\Domain\\Refunds\\Actions\\FailRefund',
            'refundstatus' => 'App\\Domain\\Refunds\\Enums\\RefundStatus',
            'refund' => 'App\\Domain\\Refunds\\Models\\Refund',
            'carbonimmutable' => 'Carbon\\CarbonImmutable',
            'uniqueconstraintviolationexception' => 'Illuminate\\Database\\UniqueConstraintViolationException',
            'throwable' => 'Throwable',
          ),
           'className' => 'App\\Domain\\Payments\\Actions\\ProcessProviderWebhook',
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
      'eb927c680bceb81576b350eb0b88ddf5' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Domain\\Payments\\Actions',
         'uses' => 
        array (
          'paymentstatus' => 'App\\Domain\\Payments\\Enums\\PaymentStatus',
          'webhookstatus' => 'App\\Domain\\Payments\\Enums\\WebhookStatus',
          'webhookrejectedexception' => 'App\\Domain\\Payments\\Exceptions\\WebhookRejectedException',
          'payment' => 'App\\Domain\\Payments\\Models\\Payment',
          'webhook' => 'App\\Domain\\Payments\\Models\\Webhook',
          'paymentproviderinterface' => 'App\\Domain\\Payments\\Providers\\PaymentProviderInterface',
          'completerefund' => 'App\\Domain\\Refunds\\Actions\\CompleteRefund',
          'failrefund' => 'App\\Domain\\Refunds\\Actions\\FailRefund',
          'refundstatus' => 'App\\Domain\\Refunds\\Enums\\RefundStatus',
          'refund' => 'App\\Domain\\Refunds\\Models\\Refund',
          'carbonimmutable' => 'Carbon\\CarbonImmutable',
          'uniqueconstraintviolationexception' => 'Illuminate\\Database\\UniqueConstraintViolationException',
          'throwable' => 'Throwable',
        ),
         'className' => 'App\\Domain\\Payments\\Actions\\ProcessProviderWebhook',
         'functionName' => 'processRefund',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'App\\Domain\\Payments\\Actions',
           'uses' => 
          array (
            'paymentstatus' => 'App\\Domain\\Payments\\Enums\\PaymentStatus',
            'webhookstatus' => 'App\\Domain\\Payments\\Enums\\WebhookStatus',
            'webhookrejectedexception' => 'App\\Domain\\Payments\\Exceptions\\WebhookRejectedException',
            'payment' => 'App\\Domain\\Payments\\Models\\Payment',
            'webhook' => 'App\\Domain\\Payments\\Models\\Webhook',
            'paymentproviderinterface' => 'App\\Domain\\Payments\\Providers\\PaymentProviderInterface',
            'completerefund' => 'App\\Domain\\Refunds\\Actions\\CompleteRefund',
            'failrefund' => 'App\\Domain\\Refunds\\Actions\\FailRefund',
            'refundstatus' => 'App\\Domain\\Refunds\\Enums\\RefundStatus',
            'refund' => 'App\\Domain\\Refunds\\Models\\Refund',
            'carbonimmutable' => 'Carbon\\CarbonImmutable',
            'uniqueconstraintviolationexception' => 'Illuminate\\Database\\UniqueConstraintViolationException',
            'throwable' => 'Throwable',
          ),
           'className' => 'App\\Domain\\Payments\\Actions\\ProcessProviderWebhook',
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
      '37a34bb4b4efa1d2e46dc089c2a9d8b2' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Domain\\Payments\\Actions',
         'uses' => 
        array (
          'paymentstatus' => 'App\\Domain\\Payments\\Enums\\PaymentStatus',
          'webhookstatus' => 'App\\Domain\\Payments\\Enums\\WebhookStatus',
          'webhookrejectedexception' => 'App\\Domain\\Payments\\Exceptions\\WebhookRejectedException',
          'payment' => 'App\\Domain\\Payments\\Models\\Payment',
          'webhook' => 'App\\Domain\\Payments\\Models\\Webhook',
          'paymentproviderinterface' => 'App\\Domain\\Payments\\Providers\\PaymentProviderInterface',
          'completerefund' => 'App\\Domain\\Refunds\\Actions\\CompleteRefund',
          'failrefund' => 'App\\Domain\\Refunds\\Actions\\FailRefund',
          'refundstatus' => 'App\\Domain\\Refunds\\Enums\\RefundStatus',
          'refund' => 'App\\Domain\\Refunds\\Models\\Refund',
          'carbonimmutable' => 'Carbon\\CarbonImmutable',
          'uniqueconstraintviolationexception' => 'Illuminate\\Database\\UniqueConstraintViolationException',
          'throwable' => 'Throwable',
        ),
         'className' => 'App\\Domain\\Payments\\Actions\\ProcessProviderWebhook',
         'functionName' => 'decode',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'App\\Domain\\Payments\\Actions',
           'uses' => 
          array (
            'paymentstatus' => 'App\\Domain\\Payments\\Enums\\PaymentStatus',
            'webhookstatus' => 'App\\Domain\\Payments\\Enums\\WebhookStatus',
            'webhookrejectedexception' => 'App\\Domain\\Payments\\Exceptions\\WebhookRejectedException',
            'payment' => 'App\\Domain\\Payments\\Models\\Payment',
            'webhook' => 'App\\Domain\\Payments\\Models\\Webhook',
            'paymentproviderinterface' => 'App\\Domain\\Payments\\Providers\\PaymentProviderInterface',
            'completerefund' => 'App\\Domain\\Refunds\\Actions\\CompleteRefund',
            'failrefund' => 'App\\Domain\\Refunds\\Actions\\FailRefund',
            'refundstatus' => 'App\\Domain\\Refunds\\Enums\\RefundStatus',
            'refund' => 'App\\Domain\\Refunds\\Models\\Refund',
            'carbonimmutable' => 'Carbon\\CarbonImmutable',
            'uniqueconstraintviolationexception' => 'Illuminate\\Database\\UniqueConstraintViolationException',
            'throwable' => 'Throwable',
          ),
           'className' => 'App\\Domain\\Payments\\Actions\\ProcessProviderWebhook',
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
      '/home/miguelsapalo/payparcel/backend/app/Domain/Payments/Actions/ProcessProviderWebhook.php' => '1fed0f1e054393c7e51488a342f67f221fd666c5fdf71c38b51f23586a5e75ac',
    ),
  ),
));