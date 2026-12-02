<?php
// Helpers: escape every value for XML, and format numbers like the original view.
$x = function ($value) {
    return htmlspecialchars((string) $value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
};
$fmt = function ($value) {
    return Yii::app()->numberFormatter->format('#,##0.00', $value);
};

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<TaxInvoiceBulk xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">
    <TIN>0031486434413000</TIN>
    <ListOfTaxInvoice>
<?php foreach ($saleInvoiceHeaders as $saleInvoiceHeader): ?>
<?php $customerTin = CHtml::value($saleInvoiceHeader, 'customer.tax_registration_number'); ?>
        <TaxInvoice>
            <TaxInvoiceDate><?php echo $x(CHtml::value($saleInvoiceHeader, 'date')); ?></TaxInvoiceDate>
            <TaxInvoiceOpt>Normal</TaxInvoiceOpt>
            <TrxCode>04</TrxCode>
            <AddInfo/>
            <CustomDoc/>
            <RefDesc><?php echo $x($saleInvoiceHeader->getCodeNumber(SaleInvoiceHeader::CN_CONSTANT)); ?></RefDesc>
            <FacilityStamp/>
            <SellerIDTKU>0031486434413000000000</SellerIDTKU>
            <BuyerTin><?php echo $x($customerTin); ?></BuyerTin>
            <BuyerDocument>TIN</BuyerDocument>
            <BuyerCountry>IDN</BuyerCountry>
            <BuyerDocumentNumber/>
            <BuyerName><?php echo $x(CHtml::value($saleInvoiceHeader, 'customer.company')); ?></BuyerName>
            <BuyerAdress><?php echo $x(CHtml::value($saleInvoiceHeader, 'customer.address_main')); ?></BuyerAdress>
            <BuyerEmail><?php echo $x(CHtml::value($saleInvoiceHeader, 'customer.email')); ?></BuyerEmail>
            <BuyerIDTKU><?php echo $x($customerTin); ?>000000</BuyerIDTKU>
            <ListOfGoodService>
<?php foreach ($saleInvoiceHeader->saleInvoiceDetails as $saleInvoiceDetail): ?>
<?php
    // Build the item name in plain PHP, guarding against a missing work order detail.
    $wo = $saleInvoiceDetail->workOrderCuttingDetail;
    $name = CHtml::value($saleInvoiceDetail, 'workOrderCuttingDetail.job_number') . ' - ' . CHtml::value($saleInvoiceDetail, 'grade_name');

    if ($wo !== null && $wo->height_quote != 0 && $wo->length_quote != 0) {
        $isRound = ($wo->product_category_id == 2);

        $quote = ($isRound ? 'Dia. ' : '') . $fmt($wo->height_quote);
        if (!$isRound) {
            $quote .= ' x ' . $fmt($wo->width_quote);
        }
        $quote .= ' x ' . $fmt($wo->length_quote);

        $request = ($isRound ? 'Dia. ' : '') . $fmt($wo->height_request);
        if (!$isRound) {
            $request .= ' x ' . $fmt($wo->width_request);
        }
        $request .= ' x ' . $fmt($wo->length_request);

        $name .= ' -- ' . $quote . ' || ' . $request;
    }

    $usesQuantity = ($saleInvoiceDetail->is_using_weight == SaleInvoiceDetail::IS_USING_QUANTITY);
?>
                <GoodService>
                    <Opt>A</Opt>
                    <Code>720000</Code>
                    <Name><?php echo $x($name); ?></Name>
                    <Unit><?php echo $usesQuantity ? 'UM.0021' : 'UM.0003'; ?></Unit>
                    <Price><?php echo $x(CHtml::value($saleInvoiceDetail, 'unit_price')); ?></Price>
                    <Qty><?php echo $x(CHtml::value($saleInvoiceDetail, $usesQuantity ? 'quantity' : 'weight')); ?></Qty>
                    <TotalDiscount>0.00</TotalDiscount>
                    <TaxBase><?php echo $x(CHtml::value($saleInvoiceDetail, 'total')); ?></TaxBase>
                    <OtherTaxBase><?php echo $x(CHtml::value($saleInvoiceDetail, 'totalWithCoretax')); ?></OtherTaxBase>
                    <VATRate>12</VATRate>
                    <VAT><?php echo $x(CHtml::value($saleInvoiceDetail, 'totalWithTax')); ?></VAT>
                    <STLGRate>0</STLGRate>
                    <STLG>0.00</STLG>
                </GoodService>
<?php endforeach; ?>
            </ListOfGoodService>
        </TaxInvoice>
<?php endforeach; ?>
    </ListOfTaxInvoice>
</TaxInvoiceBulk>
