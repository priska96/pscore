<?php
/**
 * Cosmosfarm_Members_Subscription_Product_Table
 * @link https://www.cosmosfarm.com/
 * @copyright Copyright 2020 Cosmosfarm. All rights reserved.
 */
class Cosmosfarm_Members_Subscription_Product_Table extends WP_List_Table {
	
	public function __construct(){
		parent::__construct();
	}
	
	public function prepare_items(){
		$columns = $this->get_columns();
		$hidden = array();
		$sortable = array();
		$this->_column_headers = array($columns, $hidden, $sortable);
		
		$target = isset($_GET['target']) ? sanitize_text_field($_GET['target']) : '';
		$keyword = isset($_GET['s']) ? sanitize_text_field($_GET['s']) : '';
		
		$per_page = 20;
		$product = new Cosmosfarm_Members_Subscription_Product();
		$args = array(
			'post_type'      => $product->post_type,
			'orderby'        => 'ID',
			'posts_per_page' => $per_page,
			'paged'          => $this->get_pagenum()
		);
		if($keyword){
			$args['s'] = $keyword;
		}
		$query = new WP_Query($args);
		$this->items = $query->posts;
		
		$this->set_pagination_args(array('total_items'=>$query->found_posts, 'per_page'=>$per_page));
	}
	
	public function get_table_classes(){
		$classes = parent::get_table_classes();
		$classes[] = 'cosmosfarm-members';
		$classes[] = 'subscription-product';
		return $classes;
	}
	
	public function no_items(){
		echo __('No products found.', 'cosmosfarm-members');
	}
	
	public function get_columns(){
		return array(
			'cb' => '<input type="checkbox">',
			'thumbnail' => edu_members_label('썸네일'),
			'title' => edu_members_label('상품 이름'),
			'price' => edu_members_label('가격'),
			'type' => edu_members_label('이용기간'),
			'active' => edu_members_label('정기결제'),
			'first_free' => edu_members_label('첫 결제 무료 이용기간'),
			'role' => edu_members_label('사용자 역할(Role)'),
			'multiple_pay' => edu_members_label('여러번 결제 가능'),
		);
	}
	
	function get_bulk_actions(){
		return array(
			'delete' => __('Delete Permanently', 'cosmosfarm-members')
		);
	}
	
	public function display_rows(){
		foreach($this->items as $post){
			$product = new Cosmosfarm_Members_Subscription_Product($post->ID);
			$this->single_row($product);
		}
	}
	
	public function single_row($product){
		$edit_url = admin_url("admin.php?page=cosmosfarm_subscription_product&product_id={$product->ID}");
		
		echo '<tr data-product-id="'.$product->ID.'">';
		
		echo '<th scope="row" class="check-column">';
		echo '<input type="checkbox" name="product_id[]" value="'.$product->ID.'">';
		echo '</th>';
		
		echo '<td>';
		echo get_the_post_thumbnail($product->ID(), 'thumbnail');
		echo '</td>';
		
		echo '<td>';
		echo "<div><strong><a href=\"{$edit_url}\" class=\"row-title\" title=\"" . esc_attr(edu_members_label('상품 정보')) . "\">{$product->post_title}</a></strong></div>";
		echo '<div>'.mb_strimwidth(wp_strip_all_tags($product->excerpt()), 0, 50, '...', 'UTF-8').'</div>';
		echo '</td>';
		
		$first_price = get_post_meta($product->ID(), 'first_price', true);
		if($first_price){
			echo '<td>';
			echo sprintf('<div>%s</div>', cosmosfarm_members_currency_format($product->price()));
			echo sprintf('<div>(첫 결제 가격:%s)</div>', cosmosfarm_members_currency_format($first_price));
			echo '</td>';
		}
		else{
			echo '<td>';
			echo cosmosfarm_members_currency_format($product->price());
			echo '</td>';
		}
		
		echo '<td>';
		echo $product->subscription_type_format();
		echo '</td>';
		
		echo '<td>';
		echo $product->subscription_active() ? edu_members_label('이용기간 만료 후 자동 결제') : edu_members_label('자동 결제 없음');
		echo '</td>';
		
		echo '<td>';
		echo $product->subscription_first_free_format();
		echo '</td>';
		
		echo '<td>';
		echo $product->subscription_role() ? edu_members_label(_x(wp_roles()->roles[$product->subscription_role()]['name'], 'User role')) : edu_members_label('역할 변경 없음');
		echo '</td>';
		
		echo '<td>';
		echo $product->subscription_multiple_pay() ? edu_members_label('활성화') : edu_members_label('비활성화');
		echo '</td>';
		
		echo '</tr>';
	}
	
	public function search_box($text, $input_id){
		$target = isset($_GET['target']) ? sanitize_text_field($_GET['target']) : '';
	?>
	<p class="search-box">
		<input type="search" id="<?php echo $input_id?>" name="s" value="<?php _admin_search_query()?>">
		<?php submit_button($text, 'button', false, false, array('id'=>'search-submit'))?>
	</p>
	<?php }
}
?>