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
<?php foreach ($materialInvoiceHeaders as $materialInvoiceHeader): ?>
<?php $customerTin = CHtml::value($materialInvoiceHeader, 'customer.tax_registration_number'); ?>
        <TaxInvoice>
            <TaxInvoiceDate><?php echo $x(CHtml::value($materialInvoiceHeader, 'date')); ?></TaxInvoiceDate>
            <TaxInvoiceOpt>Normal</TaxInvoiceOpt>
            <TrxCode>04</TrxCode>
            <AddInfo/>
            <CustomDoc/>
            <RefDesc><?php echo $x($materialInvoiceHeader->getCodeNumber(MaterialInvoiceHeader::CN_CONSTANT)); ?></RefDesc>
            <FacilityStamp/>
            <SellerIDTKU>0031486434413000000000</SellerIDTKU>
            <BuyerTin><?php echo $x($customerTin); ?></BuyerTin>
            <BuyerDocument>TIN</BuyerDocument>
            <BuyerCountry>IDN</BuyerCountry>
            <BuyerDocumentNumber/>
            <BuyerName><?php echo $x(CHtml::value($materialInvoiceHeader, 'customer.company')); ?></BuyerName>
            <BuyerAdress><?php echo $x(CHtml::value($materialInvoiceHeader, 'customer.address_main')); ?></BuyerAdress>
            <BuyerEmail><?php echo $x(CHtml::value($materialInvoiceHeader, 'customer.email')); ?></BuyerEmail>
            <BuyerIDTKU><?php echo $x($customerTin); ?>000000</BuyerIDTKU>
            <ListOfGoodService>
<?php foreach ($materialInvoiceHeader->materialInvoiceDetails as $saleInvoiceDetail): ?>
<?php
    $name = CHtml::value($saleInvoiceDetail, 'material_name');

    $quote = $fmt($saleInvoiceDetail->height);
    $quote .= ' x ' . $fmt($saleInvoiceDetail->width);
    $quote .= ' x ' . $fmt($saleInvoiceDetail->length);

    $name .= ' -- ' . $quote;

    $usesQuantity = ($saleInvoiceDetail->is_using_weight == MaterialInvoiceDetail::IS_USING_QUANTITY);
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
