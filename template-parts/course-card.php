<?php
$course_id = get_the_ID();
$mode = get_post_meta( $course_id, 'fc_training_mode', true ) ?: 'Tatap Muka';
$city = get_post_meta( $course_id, 'fc_training_city', true ) ?: 'Yogyakarta';
$date = get_post_meta( $course_id, 'fc_training_date', true ) ?: 'Jadwal dapat disesuaikan';
$terms = get_the_terms( $course_id, 'fc_training_type' );
$course_type = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : 'Sertifikasi';
$image = get_the_post_thumbnail_url( $course_id, 'fc-course-card' );
?>
<article class="fc-card fc-course-card fc-reveal" data-title="<?php echo esc_attr( strtolower( get_the_title() ) ); ?>" data-mode="<?php echo esc_attr( strtolower( $mode ) ); ?>" data-city="<?php echo esc_attr( strtolower( $city ) ); ?>" data-type="<?php echo esc_attr( strtolower( $course_type ) ); ?>">
	<a class="fc-card__image" href="<?php the_permalink(); ?>" aria-label="<?php the_title_attribute(); ?>">
		<?php if ( $image ) : ?><img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy"><?php else : ?><img src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=600&q=78" alt="Pelatihan keselamatan kerja" loading="lazy"><?php endif; ?>
		<span class="fc-card__badge"><?php echo esc_html( $mode ); ?></span>
	</a>
	<div class="fc-card__body"><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3><div class="fc-card__meta"><span><?php echo esc_html( $course_type ); ?></span><span><?php echo esc_html( $city ); ?></span><span>▦ <?php echo esc_html( $date ); ?></span></div></div>
</article>
