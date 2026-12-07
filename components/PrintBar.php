<?php


namespace app\components;


use ReflectionException;

/**
 * Class PrintBar
 */
class PrintBar
{
    private $shop_id;
    private $api_key;
    private $api_host = 'https://api.printbar.ru';
    private $api_version = 'v1';
    private $handle;
    private $result;
    protected $request_method;

    /**
     * PrintBar constructor.
     * @param $shop_id
     * @param $api_key
     * @return void
     */
    public function __construct($shop_id, $api_key)
    {
        $this->shop_id = $shop_id;
        $this->api_key = $api_key;
    }

    /**
     * @return string $api_key
     **/
    public function getApiKey()
    {
        return $this->api_key;
    }

    /**
     * @param string $api_key
     * @return void
     */
    public function setApiKey($api_key)
    {
        $this->shop_id = $api_key;
    }

    /**
     * @return int $shop_id
     **/
    public function getShopId()
    {
        return $this->shop_id;
    }

    /**
     * @param int $shop_id
     * @return void
     **/
    public function setSopId($shop_id)
    {
        $this->shop_id = $shop_id;
    }

    /**
     * @return array
     **/
    public function getTypes()
    {
        return $this->curlInit()->execute($this->url('types'));
    }

    /**
     * @return array
     **/
    public function getSizes()
    {
        return $this->curlInit()->execute($this->url('sizes'));
    }

    /**
     * @return array
     **/
    public function getCollections()
    {
        return $this->curlInit()->execute($this->url('collections'));
    }

    /**
     * @param array $params
     * @return array
     **/
    public function getCatalogCollections($params = [])
    {
        return $this->curlInit()->execute($this->url('products/catalog-collections'),$params);
    }

    /**
     * @param  array $params
     * @return array
     **/
    public function getProducts($params = [])
    {
        return $this->curlInit()->execute($this->url('products'), $params);
    }

    /**
     * @param  array $params
     * @return array
     **/
    public function getCatalog($params = [])
    {
        return $this->curlInit()->execute($this->url('products/catalog'), $params);
    }

    /**
     * @param  array $params
     * @return array
     **/
    public function setOrder($params)
    {

        if (isset($params['address_detail'])) {
            $params['address_detail'] = json_encode($params['address_detail']);
        }

        if (isset($params['products'])) {
            $params['products'] = json_encode($params['products']);
        }

        return $this->curlInit()->execute($this->url('order/insert'), $params);
    }

    /**
     * @param  array $params ['country','region','city']
     * @return array
     **/
    public function getDeliveryPrices($params)
    {
        return $this->curlInit()->execute($this->url('delivery'),$params);
    }

    /**
     * @param  array $params ['order_number','payment_type']
     * @return array
     **/
    public function getOrderPaymentLink($params)
    {
        return $this->curlInit()->execute($this->url('order/payment'),$params);
    }

    /**
     * @param  array $params [order_number]
     * @return array
     **/
    public function getOrderStatuses($params)
    {
        return $this->curlInit()->execute($this->url('order/statuses'),$params);
    }

    /**
     * @param  array $params [id_type]
     * @return array
     **/
    public function getTypeCharacteristic($params)
    {
        return $this->curlInit()->execute($this->url('types/characteristic'),$params);
    }

    /**
     * @return array
     **/
    public function getShopData()
    {
        return $this->curlInit()->execute($this->url('types/shop-data'));
    }

    /**
     * @return array
     **/
    public function getPremiumData()
    {
        return $this->curlInit()->execute($this->url('types/premium-data'));
    }

    /**
     * @return array
     **/
    public function getStatusesData()
    {
        return $this->curlInit()->execute($this->url('types/statuses-data'));
    }

    /**
     * @param $params array
     * @return array
     **/
    public function getKomplectData($params)
    {
        return $this->curlInit()->execute($this->url('types/komplect-data'),$params);
    }

    /**
     * @param $params array
     * @return array
     **/
    public function getStaticPage($params)
    {
        return $this->curlInit()->execute($this->url('get-static-page'),$params);
    }

    /**
     * @param $params array
     * @return array
     **/
    public function getProductImagesData($params)
    {
        return $this->curlInit()->execute($this->url('types/product-images-data'),$params);
    }

    /**
     * @param string $method
     * @param array $params
     * @return self
     * @throws ReflectionException
     */
    public function request($method, $params = [])
    {
        if (method_exists($this, $method) && (new \ReflectionMethod($this, $method))->isPublic()) {
            $this->request_method = $method;
            $this->result = $this->$method($params);
            $this->close();
        } else {
            $this->result = $this->getErrorMethod($method);
        }
        return $this;
    }

    /**
     * @return array
     */
    public function get()
    {
        return $this->result ? $this->result : [];
    }

    /**
     * @param string $method
     * @return array
     */
    protected function getErrorMethod($method)
    {
        return [
            'error' => sprintf('The required method "%s" does not exist for %s', $method, get_class($this))
        ];
    }

    /**
     * @return array
     **/
    protected function getHeaders()
    {
        return [
            'Content-Type: application/json',
            'Accept: application/json',
            'id-shop: ' . $this->shop_id,
            'api-key: ' . $this->api_key
        ];
    }

    /**
     * @return self
     **/
    protected function curlInit()
    {
        $this->handle = curl_init();
        curl_setopt($this->handle, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($this->handle, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($this->handle, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($this->handle, CURLOPT_HTTPHEADER, $this->getHeaders());
        curl_setopt($this->handle, CURLOPT_POST, 1);
        return $this;
    }

    /**
     * @param string $url
     * @param array $fields
     * @return array $result
     **/
    protected function execute($url, $fields = [])
    {
        curl_setopt($this->handle, CURLOPT_URL, $url);
        curl_setopt($this->handle, CURLOPT_POSTFIELDS, json_encode($fields));
        $result = curl_exec($this->handle);
        $result = json_decode($result, true);
        return $result;
    }

    /**
     * @return void
     **/
    protected function close()
    {
        curl_close($this->handle);
    }

    /**
     * @param string $path
     * @return string $url
     **/
    protected function url($path)
    {
        return rtrim($this->api_host,'/') . '/api/' . $this->api_version . '/' . ltrim($path, '/');
    }
}