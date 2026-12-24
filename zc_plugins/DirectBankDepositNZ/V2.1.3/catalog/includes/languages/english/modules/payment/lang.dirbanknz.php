<?php
// DIRBANKNZ based on  $Id: DIRBANKNZ.php 1970 2010-6-22 06:57:21Z Nigel Thomson - adjusted from Crystal Jones code $
// BMH (OldNGrey) v2.1.2 2025-12-20  lang.dirbanknz.php for zc220 PHP 8.2 to PHP 8.4
// V2.1.2a 2026-04-06

$define = [
    'MODULE_PAYMENT_DIRBANKNZ_TEXT_DESCRIPTION' => 'Direct Bank Transfer NZ',
    'EMAIL_TEXT_NO_DELIVERY' => '<p>No Delivery, see below:',
    'MODULE_PAYMENT_DIRBANKNZ_TEXT_TITLE' => 'Direct-Bank-Deposit - New Zealand',
    'MODULE_PAYMENT_DIRBANKNZ_ADDRESS' => '',
    'MODULE_PAYMENT_DIRBANKNZ_PAYABLE' => '',
];

if (defined('MODULE_PAYMENT_DIRBANKNZ_STATUS') && defined('MODULE_PAYMENT_DIRBANKNZ_ACCNUM') && trim(MODULE_PAYMENT_DIRBANKNZ_ACCNUM) !== '') {
    $branch = defined('MODULE_PAYMENT_DIRBANKNZ_BRANCHNUM') ? trim(MODULE_PAYMENT_DIRBANKNZ_BRANCHNUM) : '';
    $details = $branch === '' ? '' : "Branch Number: " . $branch . "\n";
    $details .= 'Account No.: ' . MODULE_PAYMENT_DIRBANKNZ_ACCNUM;
    if (defined('MODULE_PAYMENT_DIRBANKNZ_ACCNAM') && trim(MODULE_PAYMENT_DIRBANKNZ_ACCNAM) !== '') {
        $details .= "\nAccount Name: " . MODULE_PAYMENT_DIRBANKNZ_ACCNAM;
    }
    if (defined('MODULE_PAYMENT_DIRBANKNZ_BANKNAM') && trim(MODULE_PAYMENT_DIRBANKNZ_BANKNAM) !== '') {
        $details .= "\nBank Name: " . MODULE_PAYMENT_DIRBANKNZ_BANKNAM;
    }

    // The order number is only available after the customer places the order.
    $define['MODULE_PAYMENT_DIRBANKNZ_TEXT_DESCRIPTION'] =
        'Please transfer your order total to the following account after placing your order.<br><br>' .
        '<span style="overflow-wrap:anywhere">' . nl2br(htmlspecialchars($details, ENT_QUOTES, 'UTF-8')) . '</span><br><br>' .
        'Use the payment reference in your order confirmation email. The email will also include these bank details.';

    // Preserve the existing email reference. Only the order number is a sprintf placeholder.
    $reference = ($_SESSION['customer_last_name'] ?? '') . '-' . ($_SESSION['customer_id'] ?? '');
    $footer = "Please use the following details to transfer your total order value:\n\n" .
        str_replace('%', '%%', $details . "\nReference: " . $reference) . "-%s\n\n" .
        "Thanks for your order which will ship immediately once we receive payment in the above account.\n";

    $define['MODULE_PAYMENT_DIRBANKNZ_TEXT_EMAIL_FOOTER'] = $footer;
    $define['MODULE_PAYMENT_DIRBANKNZ_HTML_EMAIL_FOOTER'] =
        '<span style="overflow-wrap:anywhere">' . nl2br(htmlspecialchars($footer, ENT_QUOTES, 'UTF-8')) . '</span>';
} elseif (defined('MODULE_PAYMENT_DIRBANKNZ_STATUS')) {
    $message = 'Please contact us for bank details before making payment.';
    $define['MODULE_PAYMENT_DIRBANKNZ_TEXT_DESCRIPTION'] = $message;
    $define['MODULE_PAYMENT_DIRBANKNZ_TEXT_EMAIL_FOOTER'] = $message;
    $define['MODULE_PAYMENT_DIRBANKNZ_HTML_EMAIL_FOOTER'] = $message;
} else {
    $define['MODULE_PAYMENT_DIRBANKNZ_TEXT_DESCRIPTION'] = '<br>Setup DirbankNZ';
    $define['MODULE_PAYMENT_DIRBANKNZ_TEXT_EMAIL_FOOTER'] = 'Please Setup DirbankNZ';
    $define['MODULE_PAYMENT_DIRBANKNZ_HTML_EMAIL_FOOTER'] = '<br>Please Setup DirbankNZ';
}

return $define;
