<?php


namespace app\controllers;

use app\components\Cart;
use app\components\GeoIp\GeoIp;
use app\components\ManagePrice;
use app\models\Orders;
use app\models\OrderProducts;
use app\models\PrintProducts;
use app\models\Prints;
use app\models\Sizes;
use app\models\Types;
use Yii;

class CartController extends Controller
{
    public function beforeAction($action)
    {
        if(Yii::$app->request->isAjax){
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        }
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        $cart = new Cart();
        $sizes = Sizes::find()->all();
        $types = Types::find()->all();
        $cart->setCartParams(GeoIp::getRecord());
        return $this->render('@app/views/'.Yii::$app->params['theme'].'/cart/index',[
            'cart' => $cart->getCart(),
            'cart_products' => $cart->getProducts(),
            'sizes' => $sizes,
            'types' => $types,
            'form'  => '_contact_form',
            'delete' => true,
        ]);
    }

    public function actionNext()
    {
        $cart = new Cart();
        $request = Yii::$app->request;
        if($request->post('full_phone')){
            if($request->post('product')){
                $cart->addProduct(Yii::$app->request->post('product'));
            }
            $cart->setCartParams([
                'phone' => $this->clearPhone($request->post('full_phone')),
                'format_phone' => $request->post('phone'),
                'email' => $request->post('email'),
                'name'  => $request->post('name'),
                'country' => $request->post('country')
            ]);
            return $this->redirect(['next-delivery']);
        }
        return $this->redirect(['index']);
    }

    public function actionNextDelivery()
    {
        $cart = new Cart();
        if($cart->getCartParam('phone')){
            $products_data = $this->productsData();
            $products = $products_data['products'];
            $total_sum = $products_data['total_sum'];

            $params = [
                'id_order' => $cart->getCartParam('id_order'),
                'phone' => $cart->getCartParam('phone'),
                'email' => $cart->getCartParam('email'),
                'name' => $cart->getCartParam('name'),
                'products' => $products
            ];

            $order = $this->api->request('setOrder',$params)->get();
            if(!empty($order['order_number'])){
                $cart->setCartParams(['id_order' => $order['order_number']]);
                $db_order = Orders::addOrder([
                    'number' => $order['order_number'],
                    'status' => '1',
                    'phone' => $params['phone'],
                    'email' => $params['email'],
                    'name' => $params['name'],
                    'total_sum' => $total_sum,
                    'delivery_cost' => 0,
                ]);
                if($db_order){
                    $cart->setCartParams(['loc_id_order' => $db_order->id_order]);
                    Orders::addOrderProducts($db_order,$this->productsToOrder());
                }
            }

            return $this->render('@app/views/'.Yii::$app->params['theme'].'/cart/_delivery_form',[
                'cart' => $cart->getCart(),
                'cart_products' => $cart->getProducts(),
                'sizes' => Sizes::find()->all(),
                'types' => Types::find()->all(),
                'form'  => '_delivery_form',
                'delete' => false
            ]);
        }
        return $this->redirect(['next']);
    }

    public function actionOrdering()
    {
        $cart = new Cart();
        $request = Yii::$app->request;
        $cart->setCartParams([
            'country' => $request->post('country'),
            'city' => $request->post('city'),
            'fast_city' => $request->post('fast_city'),
            'address' => $request->post('address'),
            'fast_address' => $request->post('fast_address'),
            'comment' => $request->post('comment'),
            'address_detail' => $request->post('address_detail'),
            'delivery' => $request->post('delivery'),
            'payment' => $request->post('payment'),
            'delivery_cost' => $request->post('delivery_cost'),
            'adressamoviv' => $request->post('adressamoviv'),
            'delivery_prime' => $request->post('delivery_prime','0')
        ]);
        $adressamoviv = '';
        $samo = '';
        $adressamoviv_id = '';
        if($request->post('adressamoviv')){
            $adressamoviv_arr = json_decode($request->post('adressamoviv'),true);
            $samo = isset($adressamoviv_arr['address']) ? $adressamoviv_arr['address'] : '';
            $adressamoviv_id = isset($adressamoviv_arr['id']) ? $adressamoviv_arr['id'] : '';
            $adressamoviv .= 'СДЕК склад: '.(isset($adressamoviv_arr['point']) ? $adressamoviv_arr['point'].', ': '').$samo.PHP_EOL;
            $adressamoviv .= (isset($adressamoviv_arr['work_schedule']) ? 'Режим работы: '.$adressamoviv_arr['work_schedule'] : '').PHP_EOL;
            $adressamoviv .= (isset($adressamoviv_arr['telephone']) ? 'Телефон: '.$adressamoviv_arr['telephone'] : '').PHP_EOL;
            $adressamoviv .= (isset($adressamoviv_arr['code']) ? '['.$adressamoviv_arr['code'].']' : '').PHP_EOL;
            $adressamoviv .= (isset($adressamoviv_arr['city_code']) ? '{'.$adressamoviv_arr['city_code'].'}' : '');
        }
        $delivery_json = [];
        if($request->post('id_delivery_price')){
            $delivery_json['id_delivery_price'] = $request->post('id_delivery_price');
        }
        if($request->post('geo_point')){
            $delivery_json['geo_id'] = $request->post('geo_point');
        }
        if($adressamoviv_id){
            $delivery_json['id_delivery_pickup'] = $adressamoviv_id;
        }

        $products_data = $this->productsData();
        $products = $products_data['products'];
        $total_sum = $products_data['total_sum'];

        $params = [
            'id_order' => (int) $cart->getCartParam('id_order'),
            'phone' => $cart->getCartParam('phone'),
            'email' => $cart->getCartParam('email'),
            'name' => $cart->getCartParam('name'),
            'delivery' => $cart->getCartParam('delivery'),
            'delivery_cost' => $cart->getCartParam('delivery_cost',0),
            'comment' => $cart->getCartParam('comment'),
            'address' => $cart->getCartParam('address'),
            'address_detail' => json_decode($cart->getCartParam('address_detail'),true),
            'payment' => $cart->getCartParam('payment'),
            'adressamoviv' => $adressamoviv,
            'delivery_json' => json_encode($delivery_json),
            'samo' => $samo,
            'delivery_prime' => $cart->getCartParam('delivery_prime',0),
            'products' => $products
        ];
        $order = $this->api->request('setOrder',$params)->get();
        if(!empty($order['order_number'])){
            $db_order = Orders::findOne(['number'=>$order['order_number']]);
            if($db_order){
                $db_order->delivery = $params['delivery'];
                $db_order->delivery_cost = $params['delivery_cost'];
                $db_order->comment = $params['comment'];
                $db_order->address = $params['address'];
                $db_order->address_detail = $cart->getCartParam('address_detail');
                $db_order->total_sum = $total_sum + (int) $params['delivery_cost'];
                $db_order->save(false);
            }
            $cart->setCartParams([
                'id_order' => '',
                'comment' => '',
                'delivery' => '',
                'delivery_cost' => '',
                'products' => [],
            ]);
            if(isset($params['payment']) && $params['payment'] == 1){
                $payment = $this->api->request('getOrderPaymentLink',[
                    'order_number' => $order['order_number'],
                    'payment_type' => 'pikassa'
                ])->get();
                if(!empty($payment['url'])){
                    if($db_order){
                        $db_order->payment_link = $payment['url'];
                        $db_order->save(false);
                    }
                    return $this->redirect($payment['url']);
                }
            }else{
                Yii::$app->session->set('accept_order',$order['order_number']);
                return  $this->redirect('/cart/accept-order/');
            }
        }
        return $this->redirect('/');
    }

    public function actionAcceptOrder()
    {
        $order_number = Yii::$app->session->get('accept_order',false);
        return $this->render('@app/views/'.Yii::$app->params['theme'].'/cart/accept',[
            'order_number' => $order_number
        ]);
    }

    public function actionGetDelivery()
    {
        $request = Yii::$app->request;
        $action = $request->post('action');
        $country = $request->post('country');
        $city = $request->post('city');
        $region = $request->post('region');

        if ($action == 'change_country'){
            if(!$city){
                if($country == 'ru'){
                    $city = $region = 'г Москва';
                }
            }
        }

        if($action == 'change_city'){
            $post_city = $request->post('fast_city');
            if($post_city){
                $post_city = explode(',',$post_city);
                $city = trim($post_city[0]);
                $region = !empty($post_city[1]) ? trim($post_city[1]) : '';
            }
        }

        $delivery = $this->getDeliveryPrices($country,$region,$city);

        return [
            'country' => $country,
            'region' => $region,
            'city' => $city,
            'action' => $action,
            'ip_data' => Yii::$app->request->userIP,
            'delivery' => $delivery,
            'delivery_html' => $this->renderAjax('@app/views/'.Yii::$app->params['theme'].'/cart/_ajax_delivery',[
                'delivery' => $delivery
            ])
        ];
    }

    public function actionAdd()
    {
        $cart = new Cart();
        $cart->addProduct(Yii::$app->request->post('product'));
        $types = Types::find()->all();
        $sizes = Sizes::find()->all();
        return array_merge($this->ajaxData(),[
            'cart_products' => $this->renderAjax('@app/views/'.Yii::$app->params['theme'].'/cart/index',[
                'cart_products' => $cart->getProducts(),
                'sizes' => $sizes,
                'types' => $types,
                'delete' => true
            ]),
        ]);
    }

    public function actionDelete()
    {
        $cart = new Cart();
        $cart->deleteProduct(Yii::$app->request->post('index',0));
        return $this->ajaxData();
    }

    public function actionUpdate(){
        $cart = new Cart();
        $cart->updateProduct(
            Yii::$app->request->post('index',0),
            Yii::$app->request->post('param'),
            Yii::$app->request->post('value')
        );
        return $this->ajaxData();
    }

    public function actionGetProductSizes()
    {
        $product = PrintProducts::findOne([
            'id_product' => (int) Yii::$app->request->get('id'),
        ]);

        if($product){
            $print = Prints::findOne([
                'id_print' => (int) $product->id_print
            ]);
            $type = Types::findOne([
                'id_type' => (int) $product->id_type
            ]);
            return [
                'html' => $this->renderAjax('_sizes',[
                    'product' => $product,
                    'print' => $print,
                    'type' =>  $type,
                    'sex' => Yii::$app->request->get('sex'),
                    'id_size' => Yii::$app->request->get('size')
                ])
            ];
        }
        return ['html' => ''];
    }

    public function actionOneClick()
    {
        $product = PrintProducts::findOne([
            'id_product' => (int) Yii::$app->request->get('id'),
        ]);

        if($product){
            $manage_price = new ManagePrice();
            $product = $manage_price->getProductPrice($product);
            $print = Prints::findOne([
                'id_print' => (int) $product->id_print
            ]);
            $type = Types::findOne([
                'id_type' => (int) $product->id_type
            ]);
            return [
                'html' => $this->renderAjax('@app/views/'.Yii::$app->params['theme'].'/cart/_fast_form',[
                    'product' => $product,
                    'print' => $print,
                    'type' =>  $type,
                    'sex' => Yii::$app->request->get('sex'),
                    'id_size' => Yii::$app->request->get('size'),
                    'dop' => Yii::$app->request->get('dop'),
                    'HD' => Yii::$app->request->get('hd'),
                    'dop_color' => Yii::$app->request->get('dop_color'),
                    'komplect' => Yii::$app->request->get('komplect'),
                    'komplect_data' => Yii::$app->request->get('komplect_data'),
                    'komplect_size' => Yii::$app->request->get('komplect_size'),
                    'cup_min_image' => Yii::$app->request->get('cup_min_image')
                ])
            ];
        }
        return ['html' => ''];
    }

    public function actionUserContactForm()
    {
        return [
            'html' => $this->renderAjax('@app/views/'.Yii::$app->params['theme'].'/cart/_user_contact_form')
        ];
    }

    public function actionSaveUserContact()
    {
        $cart = new Cart();
        $request = Yii::$app->request;
        if($request->post('full_phone')){
            $cart->setCartParams([
                'phone' => $this->clearPhone($request->post('full_phone')),
                'format_phone' => $request->post('phone'),
                'email' => $request->post('email'),
                'name'  => $request->post('name'),
                'country' => $request->post('country')
            ]);
            return [
                'success' => true,
                'html' => $this->renderAjax('@app/views/'.Yii::$app->params['theme'].'/cart/_user_contact_block'),
            ];
        }
        return [
            'success' => false,
        ];
    }

    public function actionFastAddCart()
    {
        $post_product = Yii::$app->request->post('product');
        $db_product = PrintProducts::find()->where([
            'id_product' => (int) $post_product['id_product'],
        ])->asArray()->one();
        if($db_product){
            $cart = new Cart();
            $product = array_merge($post_product,$db_product);
            $cart->addProduct($product);
            $types = Types::find()->all();
            $sizes = Sizes::find()->all();
            return array_merge($this->ajaxData(),[
                'cart_products' => $this->renderAjax('@app/views/'.Yii::$app->params['theme'].'/cart/index',[
                    'cart_products' => $cart->getProducts(),
                    'sizes' => $sizes,
                    'types' => $types,
                    'delete' => true
                ]),
            ]);
        }
    }

    protected function getDeliveryPrices($country,$region,$city)
    {
        $delivery = $this->api->request('getDeliveryPrices',[
            'country' => $country,
            'region' => $region,
            'city'=> $city
        ])->get();
        if(!empty($delivery['recommended'])){
            $delivery['recommended_id'] = 0;
            $delivery['recommended_price'] = false;
            foreach ($delivery['recommended'] as $k => $v) {
                if (isset($v['price_online'])) {
                    if ($delivery['recommended_price'] == false) {
                        $delivery['recommended_id'] = $v['id'];
                        $delivery['recommended_price'] = $v['price_online'];
                    }
                    elseif ($delivery['recommended_price'] > $v['price_online']) {
                        $delivery['recommended_id'] = $v['id'];
                        $delivery['recommended_price'] = $v['price_online'];
                    }
                }
            }
        }else{
            $delivery = [];
        }
        return $delivery;
    }

    protected function ajaxData()
    {
        $cart_widget = new \app\widgets\Cart();
        return [
            'cart_btn' => $cart_widget->init(),
            'cart_amount' => $cart_widget->getCartAmount(),
            'cart_form_amount' => $cart_widget->getCartAmount(true),
            'cart_counts_info' => $cart_widget->getCartCounts(true),
            'cart_number_goods' => $cart_widget->getNumberGoods(),
            'cart_info_block' => $cart_widget->getCartInfoBlock(),
        ];
    }

    protected function clearPhone($phone)
    {
        return preg_replace("/[^0-9]/", '',$phone);
    }

    protected function productsToOrder()
    {
        $cart = new Cart();
        $products = [];
        if($cart->getCartParam('products')) {
            foreach ($cart->getCartParam('products') as $product) {
                $product = $this->productData($product);
                $products[] = $product;
            }
        }
        return $products;
    }

    protected function productsData()
    {
        $cart = new Cart();
        $products = [];
        $total_sum = 0;
        if($cart->getCartParam('products')){
            foreach ($cart->getCartParam('products') as $product){
                if(!empty($product['komplect']) && $product['komplect'] == 1){
                    $komplect_data = false;
                    if(!empty($product['komplect_data'])){
                        $komplect_data = is_array($product['komplect_data']) ? $product['komplect_data'] : json_decode($product['komplect_data'],true);
                    }
                    if($komplect_data){
                        $price_mod = (int)$product['price']%2;
                        $dop_pr = false;
                        $dop_hd  = false;
                        $dop_pr_mod = false;
                        $dop_hd_mod = false;
                        if(!empty($product['dop'])){
                            $dop = json_decode($product['dop'],true);
                            if($dop && is_array($dop)){
                                $dop_key = array_key_first($dop);
                                $dop_cost = array_sum($dop);
                                $dop_pr_mod = $dop_cost%2;
                                $dop_pr = [
                                    'key'  => $dop_key,
                                    'cost' => (int)floor((int)$dop_cost/2)
                                ];
                            }
                        }
                        if(!empty($product['HD'])){
                            $dop = json_decode($product['HD'],true);
                            if($dop && is_array($dop)){
                                $dop_key = array_key_first($dop);
                                $dop_cost = array_sum($dop);
                                $dop_hd_mod = $dop_cost%2;
                                $dop_hd = [
                                    'key'  => $dop_key,
                                    'cost' => (int)floor((int)$dop_cost/2)
                                ];
                            }
                        }
                        foreach ($komplect_data as $k => $komplect){
                            $data = [
                                'id_product' => '0',
                                'id_product_pb' => $komplect['id_product'],
                                'id_sex' => $komplect['id_sex'],
                                'id_size' => (!empty($product['id_size']) && !empty($product['id_size'][$komplect['id_type']])) ? $product['id_size'][$komplect['id_type']] : '0',
                                'count' => 1,
                                'price' => (int) floor((int)$product['price']/2) + (($k==1 && $price_mod) ? 1 : 0),
                            ];
                            if($dop_pr){
                                $data['dop'] = json_encode([
                                    $dop_pr['key'] => ($dop_pr['cost'] + (($k==1 && $dop_pr_mod) ? 1 : 0))
                                ]);
                            }
                            if($dop_hd){
                                $data['HD'] = json_encode([
                                    $dop_hd['key'] => ($dop_hd['cost'] + (($k==1 && $dop_hd_mod) ? 1 : 0))
                                ]);
                            }
                            $komp_product = $this->productData($data);
                            $total_sum += ((int) $komp_product['price'] * (int) $komp_product['count']);
                            $products[] = $komp_product;
                        }
                    }
                }else{
                    $product = $this->productData($product);
                    $total_sum += ((int) $product['price'] * (int) $product['count']);
                    $products[] = $product;
                }
            }
        }
        return [
            'products' => $products,
            'total_sum' => $total_sum
        ];
    }

    protected function productData($product)
    {
        $dops = [];
        if(!empty($product['dop'])){
            $dop = json_decode($product['dop'],true);
            if($dop && is_array($dop)){
                $dops["1"] = [
                    "name" => array_key_first($dop),
                    'type' => 1,
                    'cost' => array_sum($dop),
                ];
                $product['price'] = (int)$product['price'] + array_sum($dop);
            }
        }

        if(!empty($product['dop_color'])){
            $dop = json_decode($product['dop_color'],true);
            if($dop && is_array($dop)){
                $dops["2"] = [
                    "name" => isset($dop['name']) ? $dop['name'] : '',
                    'type' => 2,
                    'cost' => isset($dop['cost']) ? (int)$dop['cost'] : 0,
                ];
            }
        }

        if(!empty($product['HD'])){
            $dop = json_decode($product['HD'],true);
            if($dop && is_array($dop)){
                $dops["3"] = [
                    "name" => array_key_first($dop),
                    'type' => 11,
                    'cost' => array_sum($dop),
                ];
                $product['price'] = (int)$product['price'] + array_sum($dop);
            }
        }
        return [
            'id_product' => $product['id_product_pb'],
            'id_pp' => $product['id_product_pb'],
            'sex' => $product['id_sex'],
            'size' =>  !empty($product['id_size']) ? $product['id_size'] : 0,
            'price' => $product['price'],
            'count' => $product['count'],
            'loc_id_product' => $product['id_product'],
            'id_type' => $product['id_type'],
            'dops' => json_encode($dops),
            'prodDops' => '{}'
        ];
    }
}