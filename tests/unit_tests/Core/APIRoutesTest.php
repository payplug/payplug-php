<?php
namespace PayplugTest;
use \Payplug\Core\APIRoutes;
/**
 * @group unit
 * @group ci
 * @group recommended
 */
class APIRoutesTest extends \PHPUnit\Framework\TestCase
{
    public function testThatRouteStartsWithBaseURL()
    {
        $route = APIRoutes::getRoute(APIRoutes::PAYMENT_RESOURCE);
        $expected = APIRoutes::$API_BASE_URL . '/v' . APIRoutes::API_VERSION . '/';
        $beginRoute = substr($route, 0, strlen($expected));
        $this->assertEquals($expected, $beginRoute);
    }

    public function testCreatePaymentRoute()
    {
        $route = APIRoutes::getRoute(APIRoutes::PAYMENT_RESOURCE);
        $expected = '/payments';
        $endRoute = substr($route, -strlen($expected));
        $this->assertEquals($expected, $endRoute);
    }

    public function testRetrievePaymentRoute()
    {
        $route = APIRoutes::getRoute(APIRoutes::PAYMENT_RESOURCE, 'foo');
        $expected = '/payments/foo';
        $endRoute = substr($route, -strlen($expected));
        $this->assertEquals($expected, $endRoute);
    }

    public function testListpaymentspaginationRoute()
    {
        $pagination = array('perPage' => 5, 'page' => 1);
        $route = APIRoutes::getRoute(APIRoutes::PAYMENT_RESOURCE, null, array(), $pagination);
        $expected = '/payments?perPage=5&page=1';
        $endRoute = substr($route, -strlen($expected));
        $this->assertEquals($expected, $endRoute);
    }

    public function testCreateRefundRoute()
    {
        $route = APIRoutes::getRoute(APIRoutes::REFUND_RESOURCE, null, array('PAYMENT_ID' => 'foo'));
        $expected = '/payments/foo/refunds';
        $endRoute = substr($route, -strlen($expected));
        $this->assertEquals($expected, $endRoute);
    }

    public function testRetrieveRefundRoute()
    {
        $route = APIRoutes::getRoute(APIRoutes::REFUND_RESOURCE, 'bar', array('PAYMENT_ID' => 'foo'));
        $expected = '/payments/foo/refunds/bar';
        $endRoute = substr($route, -strlen($expected));
        $this->assertEquals($expected, $endRoute);
    }

    public function testListRefundsRoute()
    {
        $route = APIRoutes::getRoute(APIRoutes::REFUND_RESOURCE, null, array('PAYMENT_ID' => 'foo'));
        $expected = '/payments/foo/refunds';
        $endRoute = substr($route, -strlen($expected));
        $this->assertEquals($expected, $endRoute);
    }

    public function testResourceIdIsUrlEncoded()
    {
        $route = APIRoutes::getRoute(APIRoutes::PAYMENT_RESOURCE, 'foo bar?x=1#y');
        $expected = '/payments/foo%20bar%3Fx%3D1%23y';
        $this->assertEquals($expected, substr($route, -strlen($expected)));
    }

    public function testSlashesInResourceIdAreEncoded()
    {
        $route = APIRoutes::getRoute(APIRoutes::PAYMENT_RESOURCE, '../account');
        $expected = '/payments/..%2Faccount';
        $this->assertEquals($expected, substr($route, -strlen($expected)));
    }

    public function testRouteParameterIsUrlEncoded()
    {
        $route = APIRoutes::getRoute(APIRoutes::REFUND_RESOURCE, 'bar', array('PAYMENT_ID' => 'a/b'));
        $expected = '/payments/a%2Fb/refunds/bar';
        $this->assertEquals($expected, substr($route, -strlen($expected)));
    }

    public function testNumericResourceIdIsAccepted()
    {
        $route = APIRoutes::getRoute(APIRoutes::PAYMENT_RESOURCE, 123);
        $expected = '/payments/123';
        $this->assertEquals($expected, substr($route, -strlen($expected)));
    }

    /**
     * @dataProvider invalidIdProvider
     * @expectedException \Payplug\Exception\InvalidResourceIdException
     */
    public function testInvalidResourceIdIsRejected($id)
    {
        APIRoutes::getRoute(APIRoutes::PAYMENT_RESOURCE, $id);
    }

    /**
     * @dataProvider invalidIdProvider
     * @expectedException \Payplug\Exception\InvalidResourceIdException
     */
    public function testInvalidRouteParameterIsRejected($id)
    {
        APIRoutes::getRoute(APIRoutes::REFUND_RESOURCE, null, array('PAYMENT_ID' => $id));
    }

    public function invalidIdProvider()
    {
        return array(
            'empty' => array(''),
            'dot' => array('.'),
            'dotdot' => array('..'),
            'array' => array(array('a')),
        );
    }

    public function testSetApiBaseUrl()
    {
        APIRoutes::setApiBaseUrl('https://api.payplug.com');
        $this->assertEquals('https://api.payplug.com', APIRoutes::$API_BASE_URL);


    }
}
