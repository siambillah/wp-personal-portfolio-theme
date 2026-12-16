<?php
/**
 * Front Page Portfolio Template
 *
 * @package Siam_Minimal_Portfolio
 */

get_header();

$status      = siam_portfolio_opt( 'siam_status_text', 'Lalmonirhat, Bangladesh · Open to Collaborations' );
$full_name   = siam_portfolio_opt( 'siam_full_name', 'Md. Siam Billah Forkan' );
$role        = siam_portfolio_opt( 'siam_role', 'Executive (Brand & Digital Marketing) · IT Specialist · Web Developer' );
$bio         = siam_portfolio_opt( 'siam_bio', 'Results-driven digital marketing and IT professional with hands-on experience in SEO, brand strategy, WordPress & frontend web development, graphic design, and technical support. Currently driving digital growth at Techmation Engineering Limited.' );
$email       = siam_portfolio_opt( 'siam_email', 'siambillahf@gmail.com' );
$phone       = siam_portfolio_opt( 'siam_phone', '+880 1722-668241' );
$location    = siam_portfolio_opt( 'siam_location', 'Aditmari, Lalmonirhat-5510, Bangladesh' );
$linkedin    = siam_portfolio_opt( 'siam_linkedin', 'https://linkedin.com/in/siambillah' );
$github      = siam_portfolio_opt( 'siam_github', 'https://github.com/siambillah' );
$fiverr      = siam_portfolio_opt( 'siam_fiverr', 'https://www.fiverr.com/users/siambillahf' );
$company_url = siam_portfolio_opt( 'siam_company_url', 'https://techmationbd.com' );
$wa_digits   = preg_replace( '/\D+/', '', $phone );
?>

<main id="main-content">
	<!-- Hero Section -->
	<section class="hero container">
		<?php if ( ! empty( $status ) ) : ?>
			<div class="status-pill">
				<span class="status-dot" aria-hidden="true"></span>
				<span><?php echo esc_html( $status ); ?></span>
			</div>
		<?php endif; ?>

		<h1 class="hero-title"><?php echo esc_html( $full_name ); ?></h1>
		<p class="hero-role"><?php echo esc_html( $role ); ?></p>
		<p class="hero-bio"><?php echo esc_html( $bio ); ?></p>

		<div class="hero-cta">
			<button type="button" class="btn btn-primary print-trigger">
				<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect width="12" height="8" x="6" y="14"/></svg>
				<span><?php esc_html_e( 'Print / Save A4 CV', 'siam-portfolio' ); ?></span>
			</button>
			<a href="#contact" class="btn btn-secondary"><?php esc_html_e( 'Get in Touch', 'siam-portfolio' ); ?></a>
			<?php if ( ! empty( $email ) ) : ?>
				<button type="button" id="copyEmailBtn" class="btn btn-ghost" data-email="<?php echo esc_attr( $email ); ?>">
					<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="14" height="14" x="8" y="8" rx="2" ry="2"/><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/></svg>
					<span id="copyEmailText"><?php echo esc_html( $email ); ?></span>
				</button>
			<?php endif; ?>
		</div>

		<div class="hero-links">
			<?php if ( $linkedin ) : ?><a href="<?php echo esc_url( $linkedin ); ?>" target="_blank" rel="noopener noreferrer">LinkedIn ↗</a><?php endif; ?>
			<?php if ( $github ) : ?><a href="<?php echo esc_url( $github ); ?>" target="_blank" rel="noopener noreferrer">GitHub ↗</a><?php endif; ?>
			<?php if ( $fiverr ) : ?><a href="<?php echo esc_url( $fiverr ); ?>" target="_blank" rel="noopener noreferrer">Fiverr ↗</a><?php endif; ?>
			<?php if ( $company_url ) : ?><a href="<?php echo esc_url( $company_url ); ?>" target="_blank" rel="noopener noreferrer">Techmation BD ↗</a><?php endif; ?>
			<?php if ( $wa_digits ) : ?><a href="<?php echo esc_url( 'https://wa.me/' . $wa_digits ); ?>" target="_blank" rel="noopener noreferrer">WhatsApp ↗</a><?php endif; ?>
		</div>
	</section>

	<!-- Experience Section -->
	<section id="experience" class="section container">
		<div class="section-head">
			<div>
				<span class="section-kicker">01 / <?php esc_html_e( 'Experience', 'siam-portfolio' ); ?></span>
				<h2 class="section-title"><?php esc_html_e( 'Career & Roles', 'siam-portfolio' ); ?></h2>
			</div>
		</div>

		<div class="timeline">
			<article class="timeline-item">
				<div class="timeline-meta">
					<span class="timeline-date">Present</span>
					<span class="timeline-company">Techmation Engineering Limited</span>
				</div>
				<div class="timeline-body">
					<h3>Executive (Brand &amp; Digital Marketing)</h3>
					<ul>
						<li>Manage corporate digital presence and optimize <code>techmationbd.com</code> for search visibility via SEO &amp; Google Search Console.</li>
						<li>Plan and execute social media content strategies, visual brand assets, and promotional campaigns.</li>
						<li>Provide day-to-day IT administration, office productivity support, and hardware/printer maintenance.</li>
					</ul>
				</div>
			</article>

			<article class="timeline-item">
				<div class="timeline-meta">
					<span class="timeline-date">Jul 2023 – Jun 2024</span>
					<span class="timeline-company">Bahattin Yaldiz Yatimkhana Computer Lab</span>
				</div>
				<div class="timeline-body">
					<h3>Computer Instructor</h3>
					<ul>
						<li>Trained 60+ students in foundational computer literacy, Microsoft Office, and Google Workspace tools.</li>
						<li>Designed structured practical exercises to build real-world productivity and digital readiness.</li>
					</ul>
				</div>
			</article>

			<article class="timeline-item">
				<div class="timeline-meta">
					<span class="timeline-date">2021 – Present</span>
					<span class="timeline-company">Fiverr &amp; Private Clients</span>
				</div>
				<div class="timeline-body">
					<h3>Freelance IT Specialist &amp; Designer</h3>
					<ul>
						<li>Delivered 24+ completed orders across data management, e-commerce product listing, graphic design, and web tasks.</li>
						<li>Maintained Level One Seller quality standards with high client satisfaction and repeat engagements.</li>
					</ul>
				</div>
			</article>
		</div>
	</section>

	<!-- Selected Work (Dynamic CPT with Fallback) -->
	<section id="work" class="section container">
		<div class="section-head">
			<div>
				<span class="section-kicker">02 / <?php esc_html_e( 'Selected Work', 'siam-portfolio' ); ?></span>
				<h2 class="section-title"><?php esc_html_e( 'Projects & Highlights', 'siam-portfolio' ); ?></h2>
			</div>
			<?php
			$projects_query = new WP_Query(
				array(
					'post_type'      => 'portfolio_project',
					'posts_per_page' => 6,
					'post_status'    => 'publish',
				)
			);
			if ( $projects_query->have_posts() ) :
				?>
				<a href="<?php echo esc_url( get_post_type_archive_link( 'portfolio_project' ) ); ?>" class="card-link"><?php esc_html_e( 'All Projects ↗', 'siam-portfolio' ); ?></a>
			<?php endif; ?>
		</div>

		<div class="bento-grid">
			<?php if ( $projects_query->have_posts() ) : ?>
				<?php
				while ( $projects_query->have_posts() ) :
					$projects_query->the_post();
					$tag = get_post_meta( get_the_ID(), '_siam_project_tag', true );
					$url = get_post_meta( get_the_ID(), '_siam_project_url', true );
					?>
					<article class="card">
						<?php if ( has_post_thumbnail() ) : ?>
							<div class="card-thumb"><?php the_post_thumbnail( 'medium_large' ); ?></div>
						<?php endif; ?>
						<?php if ( $tag ) : ?>
							<div class="card-tag"><?php echo esc_html( $tag ); ?></div>
						<?php endif; ?>
						<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
						<p><?php echo esc_html( get_the_excerpt() ); ?></p>
						<a href="<?php echo esc_url( $url ? $url : get_permalink() ); ?>" <?php echo $url ? 'target="_blank" rel="noopener noreferrer"' : ''; ?> class="card-link">
							<?php echo $url ? esc_html__( 'View Live ↗', 'siam-portfolio' ) : esc_html__( 'Read Case Study ↗', 'siam-portfolio' ); ?>
						</a>
					</article>
				<?php endwhile; ?>
				<?php wp_reset_postdata(); ?>
			<?php else : ?>
				<article class="card">
					<div class="card-tag">Brand &amp; SEO</div>
					<h3>Techmation Digital Presence</h3>
					<p>End-to-end brand communication, search engine optimization, Google Search Console monitoring, and social media growth for an engineering enterprise.</p>
					<a href="https://techmationbd.com" target="_blank" rel="noopener noreferrer" class="card-link">Visit techmationbd.com ↗</a>
				</article>
				<article class="card">
					<div class="card-tag">Web &amp; Automation</div>
					<h3>WordPress, Frontend &amp; Apps Script</h3>
					<p>Building clean responsive web pages with HTML5, CSS3, JavaScript, and WordPress, alongside workflow automation using Google Sheets Apps Script and Python.</p>
					<a href="https://github.com/siambillah" target="_blank" rel="noopener noreferrer" class="card-link">Explore GitHub ↗</a>
				</article>
				<article class="card">
					<div class="card-tag">Freelance Track Record</div>
					<h3>24+ Fiverr Projects Delivered</h3>
					<p>Consistent delivery in structured data analysis, product listing, Photoshop/Illustrator visuals, and video editing with Premiere Pro &amp; After Effects.</p>
					<a href="https://www.fiverr.com/users/siambillahf" target="_blank" rel="noopener noreferrer" class="card-link">View Fiverr Profile ↗</a>
				</article>
				<article class="card">
					<div class="card-tag">IT &amp; Training</div>
					<h3>ICT Instruction &amp; System Support</h3>
					<p>60+ students mentored in practical ICT skills, plus hands-on hardware maintenance for Toshiba &amp; Canon printers, photocopiers, and office networks.</p>
				</article>
			<?php endif; ?>
		</div>
	</section>

	<!-- Skills -->
	<section id="skills" class="section container">
		<div class="section-head">
			<div>
				<span class="section-kicker">03 / <?php esc_html_e( 'Capabilities', 'siam-portfolio' ); ?></span>
				<h2 class="section-title"><?php esc_html_e( 'Skills & Tools', 'siam-portfolio' ); ?></h2>
			</div>
		</div>

		<div class="skills-grid">
			<div class="skill-group">
				<h3>Web &amp; Scripting</h3>
				<div class="pill-list">
					<span>HTML5</span><span>CSS3</span><span>JavaScript</span><span>WordPress</span><span>Blogger</span><span>Python</span><span>Google Apps Script</span>
				</div>
			</div>
			<div class="skill-group">
				<h3>Design &amp; Media</h3>
				<div class="pill-list">
					<span>Adobe Photoshop CC</span><span>Adobe Illustrator CC</span><span>Adobe Premiere Pro</span><span>After Effects</span><span>Adobe Audition CC</span><span>Canva</span><span>OBS Live</span>
				</div>
			</div>
			<div class="skill-group">
				<h3>Marketing, Data &amp; Office</h3>
				<div class="pill-list">
					<span>SEO Optimization</span><span>Google Search Console</span><span>Data Analysis</span><span>Microsoft Excel</span><span>Microsoft Word &amp; PowerPoint</span><span>Google Workspace</span>
				</div>
			</div>
			<div class="skill-group">
				<h3>IT &amp; Hardware</h3>
				<div class="pill-list">
					<span>System Administration</span><span>IT Support</span><span>Printer &amp; Photocopier Maintenance (Toshiba, Canon)</span>
				</div>
			</div>
		</div>
	</section>

	<!-- Education & Training -->
	<section id="education" class="section container">
		<div class="section-head">
			<div>
				<span class="section-kicker">04 / <?php esc_html_e( 'Background', 'siam-portfolio' ); ?></span>
				<h2 class="section-title"><?php esc_html_e( 'Education & Training', 'siam-portfolio' ); ?></h2>
			</div>
		</div>

		<div class="two-col">
			<div class="panel">
				<h3 class="panel-title"><?php esc_html_e( 'Academic Education', 'siam-portfolio' ); ?></h3>
				<ul class="clean-list">
					<li>
						<div class="list-row"><strong>M.A. in History &amp; Archaeology</strong><span class="mono">2018</span></div>
						<span class="muted">Begum Rokeya University, Rangpur (BRUR) · CGPA: 3.42 / 4.00</span>
					</li>
					<li>
						<div class="list-row"><strong>B.A. in History &amp; Archaeology</strong><span class="mono">2017</span></div>
						<span class="muted">Begum Rokeya University, Rangpur (BRUR) · CGPA: 3.39 / 4.00</span>
					</li>
					<li>
						<div class="list-row"><strong>Alim (General)</strong><span class="mono">2012</span></div>
						<span class="muted">Paotana Fazil Madrasah (BMEB) · GPA: 5.00 / 5.00</span>
					</li>
					<li>
						<div class="list-row"><strong>Dakhil (General)</strong><span class="mono">2010</span></div>
						<span class="muted">Paotana Fazil Madrasah (BMEB) · GPA: 5.00 / 5.00</span>
					</li>
				</ul>
			</div>

			<div class="panel">
				<h3 class="panel-title"><?php esc_html_e( 'Professional Training', 'siam-portfolio' ); ?></h3>
				<ul class="clean-list">
					<li>
						<div class="list-row"><strong>Computer Basic &amp; ICT Application</strong><span class="mono">181 Days · Grade A</span></div>
						<span class="muted">Youth Training Centre, Lalmonirhat</span>
					</li>
					<li>
						<div class="list-row"><strong>Freelancing &amp; Outsourcing Course</strong><span class="mono">26 Days · Grade A</span></div>
						<span class="muted">Youth Training Centre, Lalmonirhat</span>
					</li>
					<li>
						<div class="list-row"><strong>Entrepreneurship Development Programme</strong><span class="mono">5 Days</span></div>
						<span class="muted">BSCIC, Lalmonirhat</span>
					</li>
					<li>
						<div class="list-row"><strong>ICT &amp; Capacity Building for University Studies</strong><span class="mono">1 Day</span></div>
						<span class="muted">Begum Rokeya University, Rangpur</span>
					</li>
				</ul>
			</div>
		</div>
	</section>

	<?php
	$recent_posts = new WP_Query(
		array(
			'post_type'      => 'post',
			'posts_per_page' => 2,
			'post_status'    => 'publish',
		)
	);
	if ( $recent_posts->have_posts() ) :
		?>
		<section id="blog" class="section container">
			<div class="section-head">
				<div>
					<span class="section-kicker">05 / <?php esc_html_e( 'Writing', 'siam-portfolio' ); ?></span>
					<h2 class="section-title"><?php esc_html_e( 'Latest Articles', 'siam-portfolio' ); ?></h2>
				</div>
			</div>
			<div class="bento-grid">
				<?php
				while ( $recent_posts->have_posts() ) :
					$recent_posts->the_post();
					?>
					<article class="card">
						<div class="card-tag"><?php echo esc_html( get_the_date() ); ?></div>
						<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
						<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
						<a href="<?php the_permalink(); ?>" class="card-link"><?php esc_html_e( 'Read Article ↗', 'siam-portfolio' ); ?></a>
					</article>
				<?php endwhile; ?>
				<?php wp_reset_postdata(); ?>
			</div>
		</section>
	<?php endif; ?>

	<!-- Contact -->
	<section id="contact" class="section container">
		<div class="contact-box">
			<div>
				<span class="section-kicker"><?php esc_html_e( 'Contact', 'siam-portfolio' ); ?></span>
				<h2 class="section-title"><?php esc_html_e( 'Let’s Work Together', 'siam-portfolio' ); ?></h2>
				<p class="muted"><?php esc_html_e( 'Available for digital marketing, SEO, WordPress/web development, and IT support collaborations.', 'siam-portfolio' ); ?></p>
			</div>
			<div class="contact-details">
				<?php if ( $email ) : ?>
					<a href="mailto:<?php echo esc_attr( $email ); ?>" class="contact-row">
						<span class="contact-label"><?php esc_html_e( 'Email', 'siam-portfolio' ); ?></span>
						<span><?php echo esc_html( $email ); ?></span>
					</a>
				<?php endif; ?>
				<?php if ( $phone ) : ?>
					<a href="tel:<?php echo esc_attr( preg_replace( '/[^+\d]/', '', $phone ) ); ?>" class="contact-row">
						<span class="contact-label"><?php esc_html_e( 'Phone / WhatsApp', 'siam-portfolio' ); ?></span>
						<span><?php echo esc_html( $phone ); ?></span>
					</a>
				<?php endif; ?>
				<?php if ( $location ) : ?>
					<div class="contact-row">
						<span class="contact-label"><?php esc_html_e( 'Location', 'siam-portfolio' ); ?></span>
						<span><?php echo esc_html( $location ); ?></span>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
