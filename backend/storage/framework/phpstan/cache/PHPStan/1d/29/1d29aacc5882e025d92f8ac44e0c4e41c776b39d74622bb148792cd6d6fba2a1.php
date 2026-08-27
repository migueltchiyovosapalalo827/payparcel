<?php declare(strict_types = 1);

// ftm-/home/miguelsapalo/payparcel/backend/app/Domain/Payments/Actions/CapturePayment.php
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v6-2.3.3',
   'data' => 
  array (
    0 => 
    array (
      '696b8b198581b9e90a846fcb35cc7f7f' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Domain\\Payments\\Actions',
         'uses' => 
        array (
          'recordauditlog' => 'App\\Domain\\Audit\\Actions\\RecordAuditLog',
          'auditaction' => 'App\\Domain\\Audit\\Enums\\AuditAction',
          'installmentplanstatus' => 'App\\Domain\\Installments\\Enums\\InstallmentPlanStatus',
          'installmentstatus' => 'App\\Domain\\Installments\\Enums\\InstallmentStatus',
          'installmentstatemachine' => 'App\\Domain\\Installments\\Services\\InstallmentStateMachine',
          'orderstatus' => 'App\\Domain\\Orders\\Enums\\OrderStatus',
          'orderstatemachine' => 'App\\Domain\\Orders\\Services\\OrderStateMachine',
          'paymentattemptstatus' => 'App\\Domain\\Payments\\Enums\\PaymentAttemptStatus',
          'paymentstatus' => 'App\\Domain\\Payments\\Enums\\PaymentStatus',
          'paymentcaptured' => 'App\\Domain\\Payments\\Events\\PaymentCaptured',
          'payment' => 'App\\Domain\\Payments\\Models\\Payment',
          'paymentstatemachine' => 'App\\Domain\\Payments\\Services\\PaymentStateMachine',
          'db' => 'Illuminate\\Support\\Facades\\DB',
        ),
         'className' => 'App\\Domain\\Payments\\Actions\\CapturePayment',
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
      'bc6777561f1a7f8a79f1417f5aa32367' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Domain\\Payments\\Actions',
         'uses' => 
        array (
          'recordauditlog' => 'App\\Domain\\Audit\\Actions\\RecordAuditLog',
          'auditaction' => 'App\\Domain\\Audit\\Enums\\AuditAction',
          'installmentplanstatus' => 'App\\Domain\\Installments\\Enums\\InstallmentPlanStatus',
          'installmentstatus' => 'App\\Domain\\Installments\\Enums\\InstallmentStatus',
          'installmentstatemachine' => 'App\\Domain\\Installments\\Services\\InstallmentStateMachine',
          'orderstatus' => 'App\\Domain\\Orders\\Enums\\OrderStatus',
          'orderstatemachine' => 'App\\Domain\\Orders\\Services\\OrderStateMachine',
          'paymentattemptstatus' => 'App\\Domain\\Payments\\Enums\\PaymentAttemptStatus',
          'paymentstatus' => 'App\\Domain\\Payments\\Enums\\PaymentStatus',
          'paymentcaptured' => 'App\\Domain\\Payments\\Events\\PaymentCaptured',
          'payment' => 'App\\Domain\\Payments\\Models\\Payment',
          'paymentstatemachine' => 'App\\Domain\\Payments\\Services\\PaymentStateMachine',
          'db' => 'Illuminate\\Support\\Facades\\DB',
        ),
         'className' => 'App\\Domain\\Payments\\Actions\\CapturePayment',
         'functionName' => '__construct',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'App\\Domain\\Payments\\Actions',
           'uses' => 
          array (
            'recordauditlog' => 'App\\Domain\\Audit\\Actions\\RecordAuditLog',
            'auditaction' => 'App\\Domain\\Audit\\Enums\\AuditAction',
            'installmentplanstatus' => 'App\\Domain\\Installments\\Enums\\InstallmentPlanStatus',
            'installmentstatus' => 'App\\Domain\\Installments\\Enums\\InstallmentStatus',
            'installmentstatemachine' => 'App\\Domain\\Installments\\Services\\InstallmentStateMachine',
            'orderstatus' => 'App\\Domain\\Orders\\Enums\\OrderStatus',
            'orderstatemachine' => 'App\\Domain\\Orders\\Services\\OrderStateMachine',
            'paymentattemptstatus' => 'App\\Domain\\Payments\\Enums\\PaymentAttemptStatus',
            'paymentstatus' => 'App\\Domain\\Payments\\Enums\\PaymentStatus',
            'paymentcaptured' => 'App\\Domain\\Payments\\Events\\PaymentCaptured',
            'payment' => 'App\\Domain\\Payments\\Models\\Payment',
            'paymentstatemachine' => 'App\\Domain\\Payments\\Services\\PaymentStateMachine',
            'db' => 'Illuminate\\Support\\Facades\\DB',
          ),
           'className' => 'App\\Domain\\Payments\\Actions\\CapturePayment',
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
      '45ece49ba3d338590c051cd62ec74c6e' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Domain\\Payments\\Actions',
         'uses' => 
        array (
          'recordauditlog' => 'App\\Domain\\Audit\\Actions\\RecordAuditLog',
          'auditaction' => 'App\\Domain\\Audit\\Enums\\AuditAction',
          'installmentplanstatus' => 'App\\Domain\\Installments\\Enums\\InstallmentPlanStatus',
          'installmentstatus' => 'App\\Domain\\Installments\\Enums\\InstallmentStatus',
          'installmentstatemachine' => 'App\\Domain\\Installments\\Services\\InstallmentStateMachine',
          'orderstatus' => 'App\\Domain\\Orders\\Enums\\OrderStatus',
          'orderstatemachine' => 'App\\Domain\\Orders\\Services\\OrderStateMachine',
          'paymentattemptstatus' => 'App\\Domain\\Payments\\Enums\\PaymentAttemptStatus',
          'paymentstatus' => 'App\\Domain\\Payments\\Enums\\PaymentStatus',
          'paymentcaptured' => 'App\\Domain\\Payments\\Events\\PaymentCaptured',
          'payment' => 'App\\Domain\\Payments\\Models\\Payment',
          'paymentstatemachine' => 'App\\Domain\\Payments\\Services\\PaymentStateMachine',
          'db' => 'Illuminate\\Support\\Facades\\DB',
        ),
         'className' => 'App\\Domain\\Payments\\Actions\\CapturePayment',
         'functionName' => 'handle',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'App\\Domain\\Payments\\Actions',
           'uses' => 
          array (
            'recordauditlog' => 'App\\Domain\\Audit\\Actions\\RecordAuditLog',
            'auditaction' => 'App\\Domain\\Audit\\Enums\\AuditAction',
            'installmentplanstatus' => 'App\\Domain\\Installments\\Enums\\InstallmentPlanStatus',
            'installmentstatus' => 'App\\Domain\\Installments\\Enums\\InstallmentStatus',
            'installmentstatemachine' => 'App\\Domain\\Installments\\Services\\InstallmentStateMachine',
            'orderstatus' => 'App\\Domain\\Orders\\Enums\\OrderStatus',
            'orderstatemachine' => 'App\\Domain\\Orders\\Services\\OrderStateMachine',
            'paymentattemptstatus' => 'App\\Domain\\Payments\\Enums\\PaymentAttemptStatus',
            'paymentstatus' => 'App\\Domain\\Payments\\Enums\\PaymentStatus',
            'paymentcaptured' => 'App\\Domain\\Payments\\Events\\PaymentCaptured',
            'payment' => 'App\\Domain\\Payments\\Models\\Payment',
            'paymentstatemachine' => 'App\\Domain\\Payments\\Services\\PaymentStateMachine',
            'db' => 'Illuminate\\Support\\Facades\\DB',
          ),
           'className' => 'App\\Domain\\Payments\\Actions\\CapturePayment',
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
      '6f7e411e76c9ecaacb0df0b5330b4d41' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Domain\\Payments\\Actions',
         'uses' => 
        array (
          'recordauditlog' => 'App\\Domain\\Audit\\Actions\\RecordAuditLog',
          'auditaction' => 'App\\Domain\\Audit\\Enums\\AuditAction',
          'installmentplanstatus' => 'App\\Domain\\Installments\\Enums\\InstallmentPlanStatus',
          'installmentstatus' => 'App\\Domain\\Installments\\Enums\\InstallmentStatus',
          'installmentstatemachine' => 'App\\Domain\\Installments\\Services\\InstallmentStateMachine',
          'orderstatus' => 'App\\Domain\\Orders\\Enums\\OrderStatus',
          'orderstatemachine' => 'App\\Domain\\Orders\\Services\\OrderStateMachine',
          'paymentattemptstatus' => 'App\\Domain\\Payments\\Enums\\PaymentAttemptStatus',
          'paymentstatus' => 'App\\Domain\\Payments\\Enums\\PaymentStatus',
          'paymentcaptured' => 'App\\Domain\\Payments\\Events\\PaymentCaptured',
          'payment' => 'App\\Domain\\Payments\\Models\\Payment',
          'paymentstatemachine' => 'App\\Domain\\Payments\\Services\\PaymentStateMachine',
          'db' => 'Illuminate\\Support\\Facades\\DB',
        ),
         'className' => 'App\\Domain\\Payments\\Actions\\CapturePayment',
         'functionName' => 'settleInstallment',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'App\\Domain\\Payments\\Actions',
           'uses' => 
          array (
            'recordauditlog' => 'App\\Domain\\Audit\\Actions\\RecordAuditLog',
            'auditaction' => 'App\\Domain\\Audit\\Enums\\AuditAction',
            'installmentplanstatus' => 'App\\Domain\\Installments\\Enums\\InstallmentPlanStatus',
            'installmentstatus' => 'App\\Domain\\Installments\\Enums\\InstallmentStatus',
            'installmentstatemachine' => 'App\\Domain\\Installments\\Services\\InstallmentStateMachine',
            'orderstatus' => 'App\\Domain\\Orders\\Enums\\OrderStatus',
            'orderstatemachine' => 'App\\Domain\\Orders\\Services\\OrderStateMachine',
            'paymentattemptstatus' => 'App\\Domain\\Payments\\Enums\\PaymentAttemptStatus',
            'paymentstatus' => 'App\\Domain\\Payments\\Enums\\PaymentStatus',
            'paymentcaptured' => 'App\\Domain\\Payments\\Events\\PaymentCaptured',
            'payment' => 'App\\Domain\\Payments\\Models\\Payment',
            'paymentstatemachine' => 'App\\Domain\\Payments\\Services\\PaymentStateMachine',
            'db' => 'Illuminate\\Support\\Facades\\DB',
          ),
           'className' => 'App\\Domain\\Payments\\Actions\\CapturePayment',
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
      '/home/miguelsapalo/payparcel/backend/app/Domain/Payments/Actions/CapturePayment.php' => '18573cc33096bcfe7596ad372da709ef07a7cdc41106a50d69a5ecb7be06ac83',
    ),
  ),
));