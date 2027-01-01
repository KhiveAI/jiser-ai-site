<?php
/**
 * Teaser home page: announces that the community is being formed and takes
 * requests to join. Hero text, contact details and the join form are set in
 * Appearance > Customize > Jiser.AI Home Page. Other section text is below.
 */

get_header();

$hero_image = get_header_image();

// Bundled illustration, unless a photo is chosen in Customize.
$about_image = jiser_opt( 'about_image' ) ? jiser_opt( 'about_image' ) : get_template_directory_uri() . '/images/about.svg';

$strip = array(
	array( 'dashicons-heart', __( 'Non-commercial', 'jiser-ai' ), __( 'No membership fees, no sponsors.', 'jiser-ai' ) ),
	array( 'dashicons-groups', __( 'Peer-led', 'jiser-ai' ), __( 'Leaders learning from leaders.', 'jiser-ai' ) ),
	array( 'dashicons-lightbulb', __( 'Innovation-driven', 'jiser-ai' ), __( 'New AI concepts and designs.', 'jiser-ai' ) ),
	array( 'dashicons-building', __( 'Enterprise-focused', 'jiser-ai' ), __( 'Built around real business needs.', 'jiser-ai' ) ),
);

$who = array(
	array( 'dashicons-businessperson', __( 'CEOs and Board Members', 'jiser-ai' ), __( 'Setting the AI ambition, the investment case and the risk appetite.', 'jiser-ai' ) ),
	array( 'dashicons-admin-network', __( 'CIOs, CTOs and CDOs', 'jiser-ai' ), __( 'Deciding architecture, data readiness and build, buy or partner.', 'jiser-ai' ) ),
	array( 'dashicons-lightbulb', __( 'Chief AI Officers', 'jiser-ai' ), __( 'Standing up the AI office, governance and delivery model.', 'jiser-ai' ) ),
	array( 'dashicons-chart-bar', __( 'COOs and CFOs', 'jiser-ai' ), __( 'Redesigning operations and finance around AI, and funding it.', 'jiser-ai' ) ),
	array( 'dashicons-welcome-learn-more', __( 'CHROs', 'jiser-ai' ), __( 'Preparing the workforce, skills and culture for AI.', 'jiser-ai' ) ),
	array( 'dashicons-building', __( 'Business Unit Heads', 'jiser-ai' ), __( 'Owning the processes where AI has to earn its place.', 'jiser-ai' ) ),
);

$agenda = array(
	array( __( 'Where do we start?', 'jiser-ai' ), __( 'Finding and ranking use cases by value, feasibility and risk.', 'jiser-ai' ) ),
	array( __( 'AI and the core', 'jiser-ai' ), __( 'Layering AI over ERP, CRM and operations systems without breaking them.', 'jiser-ai' ) ),
	array( __( 'Governance and trust', 'jiser-ai' ), __( 'Policy, regulation, data sovereignty and responsible use in the region.', 'jiser-ai' ) ),
	array( __( 'Operating model', 'jiser-ai' ), __( 'The AI office, talent, upskilling and who owns what.', 'jiser-ai' ) ),
	array( __( 'Proving value', 'jiser-ai' ), __( 'Measuring return, funding scale-up and stopping what does not work.', 'jiser-ai' ) ),
	array( __( 'Agents at work', 'jiser-ai' ), __( 'Where autonomous agents are ready for enterprise processes, and where they are not.', 'jiser-ai' ) ),
);

$innovation = array(
	array( 'dashicons-lightbulb', __( 'New AI Concepts', 'jiser-ai' ), __( 'Fresh ideas for how AI can change the way enterprises run.', 'jiser-ai' ) ),
	array( 'dashicons-admin-tools', __( 'New AI Features', 'jiser-ai' ), __( 'Feature ideas formulated from the real needs that members raise.', 'jiser-ai' ) ),
	array( 'dashicons-layout', __( 'Designs and Blueprints', 'jiser-ai' ), __( 'Designs that show how a concept would work inside an enterprise.', 'jiser-ai' ) ),
	array( 'dashicons-chart-line', __( 'Enterprise Innovations', 'jiser-ai' ), __( 'New things for enterprises, taken from idea towards practice.', 'jiser-ai' ) ),
);

$how = array(
	array( 'dashicons-format-chat', __( 'Leadership Roundtables', 'jiser-ai' ), __( 'Closed-door sessions for a small group of peers. One real problem, an honest discussion.', 'jiser-ai' ) ),
	array( 'dashicons-networking', __( 'Industry Circles', 'jiser-ai' ), __( 'Standing groups by sector, so the examples fit your business.', 'jiser-ai' ) ),
	array( 'dashicons-book-alt', __( 'Shared Playbooks', 'jiser-ai' ), __( 'Frameworks, board papers and lessons learned, contributed by members.', 'jiser-ai' ) ),
	array( 'dashicons-editor-help', __( 'Ask the Community', 'jiser-ai' ), __( 'A place to put a question to peers who have already faced it.', 'jiser-ai' ) ),
);
?>

<section class="hero"<?php echo $hero_image ? ' style="background-image:url(' . esc_url( $hero_image ) . ')"' : ''; ?>>
	<div class="container">
		<span class="hero-tag"><?php echo esc_html( jiser_opt( 'hero_tag' ) ); ?></span>
		<h1><?php echo esc_html( jiser_opt( 'hero_title' ) ); ?></h1>
		<p><?php echo esc_html( jiser_opt( 'hero_text' ) ); ?></p>
		<a class="btn" href="#join"><?php esc_html_e( 'Request to Join', 'jiser-ai' ); ?></a>
		<a class="btn btn-outline" href="#how"><?php esc_html_e( 'What to Expect', 'jiser-ai' ); ?></a>
	</div>
</section>

<div class="feature-strip">
	<div class="container">
		<div class="row">
			<?php foreach ( $strip as $s ) : ?>
				<div class="col">
					<span class="dashicons <?php echo esc_attr( $s[0] ); ?>" aria-hidden="true"></span>
					<h3><?php echo esc_html( $s[1] ); ?></h3>
					<p><?php echo esc_html( $s[2] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</div>

<section id="about" class="section about">
	<div class="container">
		<div class="row">
			<div class="col col-2">
				<div class="about-image" role="img" aria-label="<?php esc_attr_e( 'Leaders meeting on a bridge', 'jiser-ai' ); ?>" style="background-image:url(<?php echo esc_url( $about_image ); ?>)"></div>
			</div>
			<div class="col col-2">
				<span class="sub"><?php esc_html_e( 'Why We Are Forming It', 'jiser-ai' ); ?></span>
				<h2><?php esc_html_e( 'Jiser means bridge.', 'jiser-ai' ); ?></h2>
				<p><?php esc_html_e( 'Every leadership team is being asked what it is doing about AI, and most are working it out alone. Jiser.AI is being formed to bridge that gap: a place where the leaders who carry both the boardroom ambition and the adoption on the ground can connect and compare notes.', 'jiser-ai' ); ?></p>
				<ul class="check-list">
					<li><?php esc_html_e( 'Honest peer conversations about what works and what does not', 'jiser-ai' ); ?></li>
					<li><?php esc_html_e( 'For senior leaders inside enterprises', 'jiser-ai' ); ?></li>
					<li><?php esc_html_e( 'A regional network across industries in the Middle East', 'jiser-ai' ); ?></li>
					<li><?php esc_html_e( 'Shaped by its members from the start', 'jiser-ai' ); ?></li>
				</ul>
				<a class="btn" href="#join"><?php esc_html_e( 'Request to Join', 'jiser-ai' ); ?></a>
			</div>
		</div>
	</div>
</section>

<section id="who" class="section section-grey">
	<div class="container">
		<?php jiser_section_title( __( 'Who It\'s For', 'jiser-ai' ), __( 'For the People Accountable for the Outcome', 'jiser-ai' ), __( 'For the leaders who decide where AI goes in the enterprise, and answer for the results.', 'jiser-ai' ) ); ?>
		<div class="row gap">
			<?php foreach ( $who as $w ) : ?>
				<div class="col col-3">
					<div class="icon-box">
						<span class="icon"><span class="dashicons <?php echo esc_attr( $w[0] ); ?>" aria-hidden="true"></span></span>
						<h3><?php echo esc_html( $w[1] ); ?></h3>
						<p><?php echo esc_html( $w[2] ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section id="agenda" class="section section-dark">
	<div class="container">
		<?php jiser_section_title( __( 'The Agenda', 'jiser-ai' ), __( 'The Questions We Will Work Through Together', 'jiser-ai' ) ); ?>
		<div class="row gap">
			<?php foreach ( $agenda as $i => $a ) : ?>
				<div class="col col-3">
					<div class="icon-box">
						<span class="icon"><span class="num"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span></span>
						<h3><?php echo esc_html( $a[0] ); ?></h3>
						<p><?php echo esc_html( $a[1] ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section id="innovation" class="section section-grey">
	<div class="container">
		<?php jiser_section_title( __( 'More Than a Community', 'jiser-ai' ), __( 'Creating What Comes Next in Enterprise AI', 'jiser-ai' ), __( 'Apart from the community, Jiser.AI will formulate new AI features and create new AI concepts, designs and innovations for enterprises.', 'jiser-ai' ) ); ?>
		<div class="row gap">
			<?php foreach ( $innovation as $n ) : ?>
				<div class="col col-4">
					<div class="icon-box">
						<span class="icon"><span class="dashicons <?php echo esc_attr( $n[0] ); ?>" aria-hidden="true"></span></span>
						<h3><?php echo esc_html( $n[1] ); ?></h3>
						<p><?php echo esc_html( $n[2] ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section id="how" class="section">
	<div class="container">
		<?php jiser_section_title( __( 'What to Expect', 'jiser-ai' ), __( 'What We Are Planning', 'jiser-ai' ), __( 'The format will be shaped with our first members. This is where we intend to start.', 'jiser-ai' ) ); ?>
		<div class="row gap">
			<?php foreach ( $how as $h ) : ?>
				<div class="col col-4">
					<div class="icon-box">
						<span class="icon"><span class="dashicons <?php echo esc_attr( $h[0] ); ?>" aria-hidden="true"></span></span>
						<h3><?php echo esc_html( $h[1] ); ?></h3>
						<p><?php echo esc_html( $h[2] ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
$latest = new WP_Query( array( 'posts_per_page' => 3, 'ignore_sticky_posts' => true ) );
if ( $latest->have_posts() ) :
	?>
	<section id="insights" class="section section-grey">
		<div class="container">
			<?php jiser_section_title( __( 'Insights', 'jiser-ai' ), __( 'Thinking from the Founders', 'jiser-ai' ), __( 'Our point of view on ERP, enterprise AI and building systems that carry what makes a business different.', 'jiser-ai' ) ); ?>
			<div class="row gap cards">
				<?php
				while ( $latest->have_posts() ) :
					$latest->the_post();
					?>
					<div class="col col-3">
						<article class="post-card">
							<?php if ( has_post_thumbnail() ) : ?>
								<div class="thumb"><?php the_post_thumbnail(); ?></div>
							<?php else : ?>
								<div class="thumb cover" aria-hidden="true"><span><?php esc_html_e( 'Jiser.AI Insights', 'jiser-ai' ); ?></span></div>
							<?php endif; ?>
							<div class="body">
								<div class="post-meta"><?php echo esc_html( get_the_date() ); ?></div>
								<h3><a class="card-link" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
								<?php the_excerpt(); ?>
								<span class="read-more"><?php esc_html_e( 'Read the Article', 'jiser-ai' ); ?> &rarr;</span>
							</div>
						</article>
					</div>
				<?php endwhile; ?>
			</div>
		</div>
	</section>
	<?php
	wp_reset_postdata();
endif;
?>

<section class="cta-band">
	<div class="container">
		<div>
			<h2><?php esc_html_e( 'Membership is now open.', 'jiser-ai' ); ?></h2>
			<p><?php esc_html_e( 'Early members help shape the agenda, the format and the house rules.', 'jiser-ai' ); ?></p>
		</div>
		<a class="btn btn-light" href="#join"><?php esc_html_e( 'Request to Join', 'jiser-ai' ); ?></a>
	</div>
</section>

<section id="join" class="section section-grey join">
	<div class="container">
		<?php jiser_section_title( __( 'Request to Join', 'jiser-ai' ), __( 'Take a Seat at the Table', 'jiser-ai' ), __( 'Membership is by request and carries no fee. The community is run for its members, not for profit.', 'jiser-ai' ) ); ?>
		<div class="row">
			<div class="col col-2">
				<ol class="steps">
					<li><h3><?php esc_html_e( 'Request to join', 'jiser-ai' ); ?></h3><p><?php esc_html_e( 'Tell us your role and the AI question on your desk.', 'jiser-ai' ); ?></p></li>
					<li><h3><?php esc_html_e( 'We review', 'jiser-ai' ); ?></h3><p><?php esc_html_e( 'A short check that you lead inside an enterprise.', 'jiser-ai' ); ?></p></li>
					<li><h3><?php esc_html_e( 'You hear from us first', 'jiser-ai' ); ?></h3><p><?php esc_html_e( 'Members are welcomed as the community opens.', 'jiser-ai' ); ?></p></li>
				</ol>
			</div>
			<div class="col col-2">
				<div class="form-box">
					<h3><?php esc_html_e( 'Membership Request', 'jiser-ai' ); ?></h3>
					<?php if ( jiser_opt( 'form_shortcode' ) ) : ?>
						<?php echo do_shortcode( jiser_opt( 'form_shortcode' ) ); ?>
					<?php else : ?>
						<?php // Placeholder only: it does not send. Add a form plugin shortcode in Customize. ?>
						<form onsubmit="return false">
							<label><?php esc_html_e( 'Full name', 'jiser-ai' ); ?><input type="text" name="jiser_name" autocomplete="name"></label>
							<label><?php esc_html_e( 'Work email', 'jiser-ai' ); ?><input type="email" name="jiser_email" autocomplete="email"></label>
							<label><?php esc_html_e( 'Company', 'jiser-ai' ); ?><input type="text" name="jiser_company" autocomplete="organization"></label>
							<label><?php esc_html_e( 'Role', 'jiser-ai' ); ?>
								<select name="jiser_role">
									<option><?php esc_html_e( 'CEO or board member', 'jiser-ai' ); ?></option>
									<option><?php esc_html_e( 'CIO, CTO or CDO', 'jiser-ai' ); ?></option>
									<option><?php esc_html_e( 'Chief AI Officer', 'jiser-ai' ); ?></option>
									<option><?php esc_html_e( 'COO, CFO or CHRO', 'jiser-ai' ); ?></option>
									<option><?php esc_html_e( 'Business unit head', 'jiser-ai' ); ?></option>
									<option><?php esc_html_e( 'Other senior leader', 'jiser-ai' ); ?></option>
								</select>
							</label>
							<label><?php esc_html_e( 'Your biggest AI question right now', 'jiser-ai' ); ?><textarea name="jiser_question" rows="3"></textarea></label>
							<button type="submit"><?php esc_html_e( 'Request to Join', 'jiser-ai' ); ?></button>
						</form>
					<?php endif; ?>
					<p class="form-note"><?php esc_html_e( 'We use your details only to review your request. We never share them.', 'jiser-ai' ); ?></p>
				</div>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
