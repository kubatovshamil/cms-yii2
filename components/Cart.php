<?php


namespace app\components;
use app\models\PrintProducts;

class Cart
{
    public $store_in_session = true;
    protected $session;
    protected $session_id = __CLASS__.'/session';
    protected $_session_cart = [];

    public function __construct()
    {
        if ($this->store_in_session){
            $this->session = \Yii::$app->session;
            if (!$this->session->has($this->session_id)){
                $this->session->set($this->session_id,[]);
            }
            $this->_session_cart = $this->session->get($this->session_id);
        }
    }

    public function addProduct($data)
    {
        $product_db = PrintProducts::find()->where([
            'id_product' => $data['id_product']
        ])->asArray()->one();
        if($product_db){
            $manage_price = new ManagePrice();
            $product_db = $manage_price->getProductPrice($product_db);
            if(is_object($product_db)){ $product_db = (array)$product_db; }
            if(isset($this->_session_cart['products'])) {
                $this->_session_cart['products'][] = array_merge($data,$product_db);
            }else{
                $this->_session_cart['products'] = [];
                $this->_session_cart['products'][] = $data;
            }
        }
        $this->session->set($this->session_id,$this->_session_cart);
    }

    public function deleteProduct($index)
    {
        if(isset($this->_session_cart['products'][$index])) {
            unset($this->_session_cart['products'][$index]);
            $this->session->set($this->session_id,$this->_session_cart);
        }
    }

    public function updateProduct($index,$param,$value)
    {
        if(isset($this->_session_cart['products'][$index])) {
            $product = $this->_session_cart['products'][$index];
            if(!empty($product['komplect']) && $param == 'id_size'){
                $data = json_decode($value,true);
                if(is_array($data)){
                    foreach ($data as $k => $v){
                        $this->_session_cart['products'][$index][$param][$k] = $v;
                    }
                }
            }else{
                $this->_session_cart['products'][$index][$param] = $value;
            }
            $this->session->set($this->session_id,$this->_session_cart);
        }
    }

    public function setCartParams($params = [])
    {
        if(!empty($params)){
            foreach ($params as $key => $value){
                $this->_session_cart[$key] = $value;
            }
        }
        $this->session->set($this->session_id,$this->_session_cart);
    }

    public function getCartParam($param,$default='')
    {
        if(!empty($this->_session_cart[$param])){
            return $this->_session_cart[$param];
        }
        return $default;
    }

    public function getCart()
    {
        return $this->_session_cart;
    }

    public function getProducts()
    {
        if(!empty($this->_session_cart['products'])){
            return [
                'products' => $this->_session_cart['products'],
                'amount' => array_sum(array_map(function ($val){
                    $dop_price = !empty($val['dop']) ? (int) array_sum(json_decode($val['dop'],true)) : 0;
                    $hd_price = !empty($val['HD']) ? (int) array_sum(json_decode($val['HD'],true)) : 0;
                    return (int) $val['price'] + $dop_price + $hd_price;
                },$this->_session_cart['products'])),
                'old_price_amount' => array_sum(array_map(function ($val){
                    $dop_price = !empty($val['dop']) ? (int) array_sum(json_decode($val['dop'],true)) : 0;
                    $hd_price = !empty($val['HD']) ? (int) array_sum(json_decode($val['HD'],true)) : 0;
                    return (int) $val['old_price'] + $dop_price + $hd_price;
                },$this->_session_cart['products']))
            ];
        }
        return false;
    }

    public function clearCart()
    {
        if ($this->session->has($this->session_id)){
            $this->session->set($this->session_id,[]);
        }
    }
}