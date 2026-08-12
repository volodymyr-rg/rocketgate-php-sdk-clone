<?php
/*
 * Copyright notice:
 * (c) Copyright 2019 RocketGate
 * All rights reserved.
 *
 * The copyright notice must not be removed without specific, prior
 * written permission from RocketGate.
 *
 * This software is protected as an unpublished work under the U.S. copyright
 * laws. The above copyright notice is not intended to effect a publication of
 * this work.
 * This software is the confidential and proprietary information of RocketGate.
 * Neither the binaries nor the source code may be redistributed without prior
 * written permission from RocketGate.
 *
 * The software is provided "as-is" and without warranty of any kind, express, implied
 * or otherwise, including without limitation, any warranty of merchantability or fitness
 * for a particular purpose.  In no event shall RocketGate be liable for any direct,
 * special, incidental, indirect, consequential or other damages of any kind, or any damages
 * whatsoever arising out of or in connection with the use or performance of this software,
 * including, without limitation, damages resulting from loss of use, data or profits, and
 * whether or not advised of the possibility of damage, regardless of the theory of liability.
 * 
 */

namespace RocketGate\Sdk;

////////////////////////////////////////////////////////////////////////////////
//
//	GatewayResponse() - Object that holds name-value pairs
//			    that describe a gateway response.
//				    
////////////////////////////////////////////////////////////////////////////////
//

class GatewayResponse extends GatewayParameterList
{
//////////////////////////////////////////////////////////////////////
//
//	GatewayResponse() - Constructor for class.
//
//////////////////////////////////////////////////////////////////////
    public function __construct()
    {
//
//	Initialize the parameter list.
//
        parent::__construct();
    }


//////////////////////////////////////////////////////////////////////
//
//	SetResults() - Set the response and reason values.
//
//////////////////////////////////////////////////////////////////////
//
    function SetResults($response, $reason)
    {
        $this->Set(GatewayResponse::RESPONSE_CODE(), $response);
        $this->Set(GatewayResponse::REASON_CODE(), $reason);
    }


//////////////////////////////////////////////////////////////////////
//
//	SetFromXML() - Set the internal parameters using
//		       the contents of an XML document.
//
//////////////////////////////////////////////////////////////////////
//
    function SetFromXML($xmlString)
    {

//
//	Create a parser for the XML.
//
        $parser = xml_parser_create('');
        xml_parser_set_option($parser, XML_OPTION_CASE_FOLDING, 0);

//
//	Parse the input string.  If there is an error,
//	note it in the response.
//
        if (xml_parse_into_struct($parser, $xmlString, $vals, $index) == 0) {
            $this->Set(GatewayResponse::EXCEPTION(),
                xml_error_string(xml_get_error_code($parser)));
            $this->SetResults(GatewayCodes::RESPONSE_REQUEST_ERROR,
                GatewayCodes::REASON_XML_ERROR);
            xml_parser_free($parser);// Release the parser
            return;  // And we're done
        }

//
//	Loop over the items in the XML document and
//	save them in the response.
//
        foreach ($vals as $val) {// Loop over elements
            if (isset($val['value']))// Is value set?
            {
                $this->Set($val['tag'], $val['value']);
            }// Save in parameters
        }

//
//	Release the parser and quit.
//
        xml_parser_free($parser);// Release the parser
    }


//////////////////////////////////////////////////////////////////////
//
//	Functions that provide constants for name-value pairs.
//
//////////////////////////////////////////////////////////////////////
//
    /* --- start response constants --- */
    // WARNING: This content is generated. Do not edit manually.
    
    /**
     * Six digit code returned by the banking institution in response to successful auth-only, ticket, and purchase transactions.
     */
    static function AUTH_NO()
    {
        return "authNo";
    }
    
    /**
     * One character response code returned in response to an Address Verification request in the transaction.  Refer to the AVSResponseCodes.pdf which summarizes the values returned for Address Verification.
     */
    static function AVS_RESPONSE()
    {
        return "avsResponse";
    }
    
    /**
     * When present, the amount remaining on a prepaid card. This value is not returned for all transactions. It is only present if the data is returned by the bank.
     */
    static function BALANCE_AMOUNT()
    {
        return "balanceAmount";
    }
    
    /**
     * When present, the currency which denominates the BALANCE_AMOUNT variable. This value is not returned for all transactions. It is only present if the data is returned by the bank.
     */
    static function BALANCE_CURRENCY()
    {
        return "balanceCurrency";
    }
    
    /**
     * The response code from the bank or processor.
     */
    static function BANK_RESPONSE_CODE()
    {
        return "bankResponseCode";
    }
    
    /**
     * This element carries the credit card issuer’s BIN which is the first 6 digits of the card that was used.
     */
    static function CARD_BIN()
    {
        return "cardBin";
    }
    
    /**
     * A comma-separated list indicating the country associated with the BIN of a card used in a credit card transaction.  The value returned can be NULL if the country is not currently known.
     */
    static function CARD_COUNTRY()
    {
        return "cardCountry";
    }
    
    /**
     * The value in this field indicates whether the card type is associated with debit, credit, or both. Valid values for this field are provided below.
     *
     * | Code | Description |
     * |------|-------------|
     * | 0    | Debit       |
     * | 1    | Credit      |
     * | 2    | Unknown     |
     */
    static function CARD_DEBIT_CREDIT()
    {
        return "cardDebitCredit";
    }
    
    /**
     * A free-form description of the card type, e.g. GOLD, PLATINUM, or PREPAID
     */
    static function CARD_DESCRIPTION()
    {
        return "cardDescription";
    }
    
    /**
     * Expiration date of a card used in a credit card transaction.  The expiration date is returned in MMYY format.
     */
    static function CARD_EXPIRATION()
    {
        return "cardExpiration";
    }
    
    /**
     * The one-way hash of card number used in a credit card transaction.  This hash value combined with the associated customer code can be used in subsequent transactions to perform purchases, voids, credits, etc..
     */
    static function CARD_HASH()
    {
        return "cardHash";
    }
    
    /**
     * Bank/Issuing Organization.
     */
    static function CARD_ISSUER_NAME()
    {
        return "cardIssuerName";
    }
    
    /**
     * Bank/Issuing organization phone number.
     */
    static function CARD_ISSUER_PHONE()
    {
        return "cardIssuerPhone";
    }
    
    /**
     * Issuing organization URL or URL of the website that contains relevant info.
     */
    static function CARD_ISSUER_URL()
    {
        return "cardIssuerUrl";
    }
    
    /**
     * Last four digits of the card number used in a credit card transaction.
     */
    static function CARD_LAST_FOUR()
    {
        return "cardLastFour";
    }
    
    /**
     * This field contains a comma-separated list indicating the geographic region associated with the card. Valid region codes are listed below. When a card belongs to more than one region, the regions will be provided in a comma-separated list, e.g. 1,2,3.
     *
     * | Code | Description                           |
     * |------|---------------------------------------|
     * | 1    | USA                                   |
     * | 2    | Canada                                |
     * | 3    | Europe                                |
     * | 4    | Asia Pacific                          |
     * | 5    | Latin America & Caribbean             |
     * | 6    | Central Europe, Middle East, & Africa |
     */
    static function CARD_REGION()
    {
        return "cardRegion";
    }
    
    /**
     * Indicator of card type used for a credit card transaction.  The following table outlines the list of values that can be returned.
     *
     * | Code         | Description      |
     * |--------------|------------------|
     * | AMEX         | American Express |
     * | CARTEBLANCHE | Carte Blanche    |
     * | CB           | Cartes Bancaires |
     * | DINERSCLUB   | Diners Club      |
     * | DISCOVER     | Discover         |
     * | JCB          | JCB              |
     * | MAESTRO      | Maestro          |
     * | MC           | MasterCard       |
     * | SOLO         | Solo             |
     * | VISA         | Visa             |
     */
    static function CARD_TYPE()
    {
        return "cardType";
    }
    
    /**
     * Possible values: TRUE or FALSE.
     *
     * If the returned cardUpdated field is set to TRUE it means that RocketGate's MIT Card Updater service has updated either the PAN of the card that was provided in the original request or the expiry date of the card that was provided in the original request, or both the PAN and the expiry date.
     *
     * When CARD_UPDATED is TRUE, integrators will find the updated card hash in the CARD_HASH (cardHash) field in the Gateway Response. Integrators will also find the updated expiry date, last-four digits, card description, and BIN in the CARD_EXPIRATION, CARD_LAST_FOUR, CARD_DESCRIPTION, and CARD_BIN fields of the Gateway Response.
     */
    static function CARD_UPDATED()
    {
        return "cardUpdated";
    }
    
    /**
     * One character response code return in response to CVV2 request in the transaction.  The following table outlines the list of values that can be returned.
     *
     * | Code | Description                      |
     * |------|----------------------------------|
     * | M    | Match                            |
     * | N    | No match                         |
     * | P    | Not processed                    |
     * | S    | Should have been present         |
     * | U    | Issuer unable to process request |
     */
    static function CVV2_CODE()
    {
        return "cvv2Code";
    }
    
    /**
     * Electronic Commerce Indicator (ECI) is a value that is returned from the Visa/MasterCard Directory Server to indicate the authentication results of your customer’s credit card payment on 3D Secure.
     *
     * | Visa Code | Description                                                                                                                                                                                                         |
     * |-----------|---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|
     * | 05        | Both cardholder and card issuing bank are 3D enabled. 3D card authentication is successful                                                                                                                          |
     * | 06        | Either cardholder or card issuing bank is not 3D enrolled. 3D card authentication is unsuccessful, in sample situations as:<br><br>1. 3D cardholder not enrolled<br><br>2. Card issuing bank is not 3D Secure ready |
     * | 07        | Authentication is unsuccessful or not attempted. The credit card is either a non-3D card or card issuing bank does not handle it as a 3D transaction                                                                |
     *
     * | MasterCard Code | Description                                                                                                                                                                                                         |
     * |-----------------|---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|
     * | 00              | Authentication is unsuccessful or not attempted. The credit card is either a non-3D card or card issuing bank does not handle it as a 3D transaction                                                                |
     * | 01              | Either cardholder or card issuing bank is not 3D enrolled. 3D card authentication is unsuccessful, in sample situations as:<br><br>1. 3D Cardholder not enrolled<br><br>2. Card issuing bank is not 3D Secure ready |
     * | 02              | Both cardholder and card issuing bank are 3D enabled. 3D card authentication is successful                                                                                                                          |
     */
    static function ECI()
    {
        return "eci";
    }
    
    /**
     * The description for an error message.
     */
    static function EXCEPTION()
    {
        return "exception";
    }
    
    /**
     * The Transaction ID in Iovation Platform.
     */
    static function IOVATION_TRACKING_NO()
    {
        return "iovationTrackingNo";
    }
    
    /**
     * The Iovation Device identifier
     */
    static function IOVATION_DEVICE()
    {
        return "iovationDevice";
    }
    
    /**
     * The Iovation Reputation Manager recommendation. The following are the valid return values.
     *
     * - A = Accept
     * - R = Review
     * - D = Decline
     */
    static function IOVATION_RESULTS()
    {
        return "iovationResults";
    }
    
    /**
     * The risk score total of all rules trigger assigned by Iovation.
     */
    static function IOVATION_SCORE()
    {
        return "iovationScore";
    }
    
    /**
     * The Number of rules triggered in Iovation scan.
     */
    static function IOVATION_RULE_COUNT()
    {
        return "iovationRuleCount";
    }
    
    /**
     * Iovation category of rule triggered. There can be multiple results. If IOVATION_RULE_COUNT is N, then there would be N rule types accessed by IOVATION_RULE_TYPE_1…IOVATION_RULE_TYPE_N
     */
    static function IOVATION_RULE_TYPE_N()
    {
        return "iovationRuleTypeN";
    }
    
    /**
     * Iovation descriptive rule name triggered. There can be multiple results. If IOVATION_RULE_COUNT is N, then there would be N rule reasons accessed by IOVATION_RULE_REASON_1…IOVATION_RULE_REASON_N
     */
    static function IOVATION_RULE_REASON_N()
    {
        return "iovationRuleReasonN";
    }
    
    /**
     * Iovation rule score triggered. There can be multiple results. If IOVATION_RULE_COUNT is N, then there would be N rule scores accessed by IOVATION_RULE_SCORE_1…IOVATION_RULE_SCORE_N
     */
    static function IOVATION_RULE_SCORE_N()
    {
        return "iovationRuleScoreN";
    }
    
    /**
     * The transaction is subject to the merchant option, ProcessorHardDeclineCodes (e.g. TSYSHardDeclineCodes). This field is only returned when the merchant has configured the option on the processor where the transaction was processed.
     */
    static function IS_BANK_HARD_DECLINE()
    {
        return "isBankHardDecline";
    }
    
    /**
     * The amount billed for the initial join operation.
     */
    static function JOIN_AMOUNT()
    {
        return "joinAmount";
    }
    
    /**
     * The date upon which the membership was created.
     */
    static function JOIN_DATE()
    {
        return "joinDate";
    }
    
    /**
     * The amount of the last successful billing operation performed
     */
    static function LAST_BILLING_AMOUNT()
    {
        return "lastBillingAmount";
    }
    
    /**
     * The date of the last successful billing operation performed.
     */
    static function LAST_BILLING_DATE()
    {
        return "lastBillingDate";
    }
    
    /**
     * The REASON_CODE of the last subscription transaction performed.
     */
    static function LAST_REASON_CODE()
    {
        return "lastReasonCode";
    }
    
    /**
     * Merchant account to which the transaction was applied. The value is a merchant account sequence ID.
     */
    static function MERCHANT_ACCOUNT()
    {
        return "merchantAccount";
    }
    
    /**
     * The scheme's advice code indicates whether merchants should retry a given declined transaction. It is usually only available for Mastercard declined transactions, some processors may return this on other card brands. Possible values are:
     *
     * | Possible values | Description                                          |
     * |-----------------|------------------------------------------------------|
     * | 01              | Updated or additional information needed             |
     * | 02              | Try again later                                      |
     * | 03              | Do not try again                                     |
     * | 04              | Token requirements not fulfilled for this token type |
     * | 21              | Payment cancellation                                 |
     * | 22              | Merchant does not qualify for product code           |
     * | 24              | Retry after 1 hour                                   |
     * | 25              | Retry after 24 hours                                 |
     * | 26              | Retry after 2 days                                   |
     * | 27              | Retry after 4 days                                   |
     * | 28              | Retry after 6 days                                   |
     * | 29              | Retry after 8 days                                   |
     * | 30              | Retry after 10 days                                  |
     */
    static function MERCHANT_ADVICE_CODE()
    {
        return "merchantAdviceCode";
    }
    
    /**
     * In the case where transactions are declined with REASON_CODE 208, 209, 210, 218, duplicate Subscriptions found this element carries the MERCHANT_CUSTOMER_ID of the existing/duplicate subscription.
     */
    static function MERCHANT_CUSTOMER_ID()
    {
        return "merchantCustomerId";
    }
    
    /**
     * In the case where transactions are declined with REASON_CODE 208, 209, 210, 218, duplicate Subscriptions found this element carries the MERCHANT_INVOICE_ID of the existing/duplicate subscription.
     */
    static function MERCHANT_INVOICE_ID()
    {
        return "merchantInvoiceId";
    }
    
    /**
     * Optional identification value used to identify the product of a transaction within RocketGate reports. For example, many reports allow you to group sales by Product ID. This string value is optional and is provided as a convenience to the merchant.
     */
    static function MERCHANT_PRODUCT_ID()
    {
        return "merchantProductId";
    }
    
    /**
     * Optional identification number used to identify the source of a transaction within RocketGate reports. For example, many reports allow you to group sales by Site ID. This integer value is optional and is provided as a convenience to the merchant.
     */
    static function MERCHANT_SITE_ID()
    {
        return "merchantSiteId";
    }
    
    /**
     * Indicates whether the transaction was completed with a PAN (a Primary Account Number, a credit card number) or with a network token instead of a PAN.
     *
     * Returns "pan" for PAN transactions or "network_token" for network token transactions.
     */
    static function PAN_TOKEN()
    {
        return "panToken";
    }
    
    /**
     * Will be set to TRUE and returned in the payload if the transaction was processed as a partial authorization (also known as a partial approval).
     */
    static function PARTIAL_AUTH()
    {
        return "partialAuth";
    }
    
    /**
     * This element carries a one-way hash of the credit card or EuroDebit account used in the transaction.  This value can be submitted in subsequent transactions to identify the card number or EuroDebit account against which a transaction is to be performed.
     */
    static function PAY_HASH()
    {
        return "payHash";
    }
    
    /**
     * This element carries the last four digits of the credit card or EuroDebit account used in the transaction.
     */
    static function PAY_LAST_FOUR()
    {
        return "payLastFour";
    }
    
    /**
     * This element carries the type of payment mechanism used in the transaction.  Currently, two types of payment mechanisms are supported.
     *
     * - CREDIT – The transaction was performed using a credit card.
     * - DEBIT – The transactions were performed using a EuroDebit account.
     */
    static function PAY_TYPE()
    {
        return "payType";
    }
    
    /**
     * This element indicates that the 3DSecure authentication is performed by the processor's MPI.  Depending on the processor, the 3DS flow and action to be performed by the merchant may be different than using RocketGate's MPI. If you are currently using a processor that performed 3DS Please contact our integration team to learn the 3DS flow for your processor.
     *
     * TRUE - The authentication is performed by the processor.
     *
     * FALSE or null - The authentication is performed by RocketGate.
     */
    static function PROCESSOR_3DS()
    {
        return "processor3ds";
    }
    
    /**
     * Integer code that indicates the success or failure of a transaction.
     *
     * A value of zero indicates that the transaction completed successfully.  In this instance, the GatewayResponse object contains details of the transaction, e.g. auth-code, etc.
     *
     * A non-zero value indicates that the transaction failed or was rejected.  In this instance, the GatewayResponse object contains a REASON_CODE that explains the failure.
     *
     * The following table outlines the response codes that can be returned.
     *
     * | Code | Description                                 | Associated Reason Codes |
     * |------|---------------------------------------------|-------------------------|
     * | 0    | Success                                     | Always 0                |
     * | 1    | Bank Decline                                | 100 through 199         |
     * | 2    | RocketGate Scrubbing Decline                | 200 through 299         |
     * | 3    | System Error                                | 300 through 399         |
     * | 4    | Rejected: Missing Fields / Field Validation | 400 through 499         |
     */
    static function RESPONSE_CODE()
    {
        return "responseCode";
    }
    
    /**
     * The unique identifier of the transaction that is returned by the processor. Each processor has different formats of the value.
     */
    static function RETRIEVAL_ID()
    {
        return "retrievalId";
    }
    
    /**
     * Integer code that provides the reason a transaction has failed.
     *
     * The [GatewayDeclineReasonCodes](https://help.rocketgate.com/support/solutions/articles/28000018169-gatewayresponse-error-decline-codes) document outlines the reason codes that can be returned.  Note that this file is subject to change.
     */
    static function REASON_CODE()
    {
        return "reasonCode";
    }
    
    /**
     * The amount which the subscription will rebill. This is returned when calling PerformRebillUpdate().
     */
    static function REBILL_AMOUNT()
    {
        return "rebillAmount";
    }
    
    /**
     * The 3-character (ISO 4217) currency code representing the currency of the rebill transaction.
     */
    static function REBILL_CURRENCY()
    {
        return "rebillCurrency";
    }
    
    /**
     * A number representing the subscription's rebill cycle at the time of the request.
     *
     * The REBILL_CYCLE field will be empty if the transaction is not a subscription payment or if the rebill cycle is unknown.
     *
     * Applies to RocketGate managed rebills.
     */
    static function REBILL_CYCLE()
    {
        return "rebillCycle";
    }
    
    /**
     * The date on which the subscription will rebill. This is returned when calling  PerformRebillUpdate().
     */
    static function REBILL_DATE()
    {
        return "rebillDate";
    }
    
    /**
     * The date on which the subscription will be canceled. This is returned when calling  PerformRebillCancel().
     */
    static function REBILL_END_DATE()
    {
        return "rebillEndDate";
    }
    
    /**
     * The current rebilling cycle.
     *
     * The following table summarizes the valid values for this argument. A numeric value specifies the frequency of rebilling in DAYS (For example rebill-freq=7 would specify a subscription that would renew every 7 days).
     *
     * | Value         | Meaning                                          |
     * |---------------|--------------------------------------------------|
     * | MONTHLY       | Rebilling occurs once per month.                 |
     * | QUARTERLY     | Rebilling occurs once per quarter, i.e. 3 months |
     * | SEMI-ANNUALLY | Rebilling occurs semi-annually, i.e. 6 months    |
     * | ANNUALLY      | Rebilling occurs annually.                       |
     * | Numeric Value | Rebilling occurs once per # of days specified    |
     */
    static function REBILL_FREQUENCY()
    {
        return "rebillFrequency";
    }
    
    /**
     * The current rebilling status.
     *
     * | Value     | Meaning                   |
     * |-----------|---------------------------|
     * | ACTIVE    | Subscription is Active.   |
     * | SUSPENDED | Subscription is Suspended |
     */
    static function REBILL_STATUS()
    {
        return "rebillStatus";
    }
    
    /**
     * Will only be present in the response payload for merchants who use RocketPay (also known as "remember me"). When present, this the field will have one of the following values:
     *
     * | Value | Meaning                                                                                                      |
     * |-------|--------------------------------------------------------------------------------------------------------------|
     * | 1     | RocketPay is enabled for the merchant, but the customer did not use RocketPay for this transaction.          |
     * | 2     | A new RocketPay wallet (also known as "remember me") was created for the paying customer.                    |
     * | 3     | The customer used an existing RocketPay wallet ("remember me"), and this is a new customer for the merchant. |
     * | 4     | The customer used an existing RocketPay wallet and is a returning customer to the merchant's site.           |
     */
    static function ROCKETPAY_INDICATOR()
    {
        return "rocketpayIndicator";
    }
    
    /**
     * Transaction settlement date returned by credit card schemes.  This is currently only returned by MasterCard and Maestro.
     *
     * This value is used in specific conditions for the card on file (CoF) feature.
     */
    static function SCHEME_SETTLEMENT_DATE()
    {
        return "schemeSettlementDate";
    }
    
    /**
     * Transaction id returned by credit card schemes.
     *
     * This value is used in specific conditions for the card on file (CoF) feature.
     */
    static function SCHEME_TRANSACTION_ID()
    {
        return "schemeTransactionId";
    }
    
    /**
     * A string containing the results of RocketGate fraud scrubbing.  This element is a string in the format shown below, where the “#” is replaced with a non-negative integer value.
     *
     * **NEGDB=#,PROFILE=#,ACTIVITY=#**
     *
     * The count provided for NEGDB indicates the number of negative database entries found that match the billing information provided by the user.  The count provided for PROFILE indicates that the number of data inconsistencies found in the billing information provided by the user.  The count provided for ACTIVITY provides an indicator of the number of recent risk-related transactions associated with the user.
     *
     * This element will be populated only be if fraud scrubbing was set to TRUE or IGNORE in the associated request.
     */
    static function SCRUB_RESULTS()
    {
        return "scrubResults";
    }
    
    /**
     * The settled value of the transaction performed on behalf of the merchant.
     *
     * This value is different than the requested amount when the currency requested is different than your base currency.
     */
    static function SETTLED_AMOUNT()
    {
        return "settledAmount";
    }
    
    /**
     * The currency in which the transaction was settled.
     *
     * This value is configured once at setup and represents the currency which you settle and report your revenues in.
     */
    static function SETTLED_CURRENCY()
    {
        return "settledCurrency";
    }
    
    /**
     * Unique sixteen-digit alpha-numeric value assigned to the transaction.
     *
     * This ID is assigned by the RocketGate network and is unique to the transaction.  It can be used to reference the transaction in reports or other inquiries.  This ID must be included in subsequent void and ticket transactions to identify the original transaction that is to be voided or ticketed.
     */
    static function TRANSACT_ID()
    {
        return "transactId";
    }
    
    /**
     * The transaction date and time as a string in the following format.
     *
     * `yyyy-MM-dd HH:mm:ss`
     */
    static function TRANSACTION_TIME()
    {
        return "transactionTime";
    }
    
    /**
     * The user-defined field. It returns the value provided in the GatewayRequest, param UDF01.
     */
    static function UDF01()
    {
        return "udf01";
    }
    
    /**
     * The user-defined field. It returns the value provided in the GatewayRequest, param UDF02.  
     */
    static function UDF02()
    {
        return "udf02";
    }
    /* --- end response constants --- */
}
