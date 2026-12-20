<?php

require_once __DIR__ . '/../src/app/plugins/acf-address/ACFAddressPluginHelper.php';

class AddressHtmlTest extends TestCase
{
  private function render($address)
  {
    $helper = new ACFAddressPluginHelper();
    $field = array(
      'address_layout' => '[[{"id":"street1"},{"id":"city"}]]',
      'address_options' => '{"street1":{"cssClass":"street","separator":","},"city":{"cssClass":"city","separator":""}}',
    );

    return trim(strip_tags($helper->valueToHtml($address, $field)));
  }

  public function test_missing_street_has_no_separator()
  {
    $this->assertSame('London', $this->render(array('city' => 'London')));
    $this->assertSame('London', $this->render(array('street1' => '', 'city' => 'London')));
  }

  public function test_zero_is_an_address_value()
  {
    $this->assertSame('0, London', $this->render(array('street1' => '0', 'city' => 'London')));
  }

  public function test_empty_and_populated_addresses()
  {
    $this->assertSame('', $this->render(array('street1' => '', 'city' => null)));
    $this->assertSame('High Street, London', $this->render(array('street1' => 'High Street', 'city' => 'London')));
  }
}
