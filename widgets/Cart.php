<?php


namespace app\widgets;



class Cart extends \app\components\Cart
{
    protected $products;

    public function __construct()
    {
        parent::__construct();
        $this->products = $this->getProducts();
    }

    public function init()
    {
        $html = '
            <a class="cart-btn '.($this->products ? 'active' : '').'" href="/cart/">
                <i class="fa fa-shopping-cart" aria-hidden="true"></i>
                <div class="cart-block">
                    <div class="cart">';
        $html .= $this->getCartCounts();
        $html .=    '</div>
                </div>
            </a>';
        return $html;
    }

    public function getCartAmount($form=false)
    {
        $html = '';
        if($this->products){
            $html = '<span id="form-order-products-sum" data-sum="'.$this->products['amount'].'">'.(!$form ? 'Ваш заказ': 'Сумма заказа').':</span><span><div>'.number_format($this->products['amount'],0,' ',' ').'</div> <div>руб.</div></span>';
        }
        return $html;
    }

    public function getCartCounts($ajax=false)
    {
        if($this->products){
            $html = '';

            if($ajax){
                $html .= '<div class="add-product-title">Товар добавлен в корзину</div>';
            }

            $html .= '<div class="empty-count-text-info">
                         <span class="cart-products-count">
                             <span class="bold">В корзине</span> '.$this->declOfNum(count($this->products['products'])).'
                         </span> 
                         <span class="cart-amount"> на '.number_format($this->products['amount'],0,' ',' ').' руб.</span>
                     </div>';
        }else{
            $html = '<div class="empty-cart-text-info">Корзина пуста</div>';
        }
        return $html;
    }

    public function declOfNum($number)
    {
        $titles = ['%d товар', '%d товара', '%d товаров'];
        $cases = array (2, 0, 1, 1, 1, 2);
        $format = $titles[ ($number%100 > 4 && $number %100 < 20) ? 2 : $cases[min($number%10, 5)] ];
        return sprintf($format, $number);
    }

    public function getNumberGoods()
    {
        $c = !empty($this->products['products']) ? count($this->products['products']) : 0;
        return $c;
    }

    public function getAmount($format=true)
    {
        if(!empty($this->products['amount'])){
            return $format ? number_format($this->products['amount'],0,' ',' ') : $this->products['amount'];
        }
        return 0;
    }

    public function getDiscount()
    {
        $discount = 0;
        if(!empty($this->products['amount'])){
            $discount = (int)$this->products['amount'] - (int)$this->products['old_price_amount'];
        }
        return number_format($discount,0,' ',' ');
    }

    public function getCartInfoBlock()
    {
        $html = '';
        $discount = 0;
        if(!empty($this->products['amount'])){
            $amount = number_format($this->products['amount'],0,' ',' ');
            $discount = (int)$this->products['amount'] - (int)$this->products['old_price_amount'];
            $html .= '<div class="bmw_text_cart_row">
                <h2>Ваш заказ <span>'.$amount.' <i class="bmw_icon-rub"></i></span></h2>
            </div>
            <div class="bmw_text_cart_row">
                <p>Товары ('.$this->getNumberGoods().' шт.) <span>'.$amount.' <i class="bmw_icon-rub"></i></span></p>
            </div>';
        }
        if($discount){
            $discount = number_format($discount,0,' ',' ');
            $html .= '<div class="bmw_text_cart_row">
                <p class="bmw_color">Скидка <span>'.$discount.' <i class="bmw_icon-rub"></i></span></p>
            </div>';
        }
        return $html;
    }
}