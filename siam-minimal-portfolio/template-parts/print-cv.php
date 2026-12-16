<?php
/**
 * Printable 1-Page A4 Curriculum Vitae Partial
 * Visible only in @media print.
 *
 * @package Siam_Minimal_Portfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$name     = siam_portfolio_opt( 'siam_full_name', 'Md. Siam Billah Forkan' );
$role     = siam_portfolio_opt( 'siam_role', 'Executive (Brand & Digital Marketing) · IT Specialist · Web Developer' );
$email    = siam_portfolio_opt( 'siam_email', 'siambillahf@gmail.com' );
$phone    = siam_portfolio_opt( 'siam_phone', '+880 1722-668241' );
$location = siam_portfolio_opt( 'siam_location', 'Aditmari, Lalmonirhat-5510, Bangladesh' );
?>
<article class="print-cv" aria-label="<?php esc_attr_e( 'Printable A4 Curriculum Vitae', 'siam-portfolio' ); ?>">
	<header class="pcv-header">
		<div>
			<h1 class="pcv-name"><?php echo esc_html( strtoupper( $name ) ); ?></h1>
			<p class="pcv-role"><?php echo esc_html( str_replace( '·', '|', $role ) ); ?></p>
		</div>
		<div class="pcv-contact">
			<span><strong>Phone:</strong> <?php echo esc_html( $phone ); ?></span>
			<span><strong>Email:</strong> <?php echo esc_html( $email ); ?></span>
			<span><strong>Address:</strong> <?php echo esc_html( $location ); ?></span>
			<span><strong>Links:</strong> linkedin.com/in/siambillah &middot; github.com/siambillah &middot; techmationbd.com</span>
		</div>
	</header>

	<section class="pcv-summary">
		<p>
			Results-oriented Brand &amp; Digital Marketing, IT, and Web Development professional experienced in SEO,
			content strategy, WordPress &amp; frontend development, graphic/video production, and office IT administration.
			Proven track record of managing corporate digital presence, instructing 60+ students, and delivering 24+ freelance projects.
		</p>
	</section>

	<div class="pcv-grid">
		<div class="pcv-main">
			<section class="pcv-section">
				<h2 class="pcv-heading"><?php esc_html_e( 'Work Experience', 'siam-portfolio' ); ?></h2>

				<div class="pcv-item">
					<div class="pcv-item-head">
						<strong>Executive (Brand &amp; Digital Marketing)</strong>
						<span>Present</span>
					</div>
					<div class="pcv-org">Techmation Engineering Limited &middot; techmationbd.com</div>
					<ul>
						<li>Manage corporate digital presence, SEO optimization, and Google Search Console analytics.</li>
						<li>Lead social media content strategy, visual branding, and digital promotional campaigns.</li>
						<li>Oversee internal IT operations, office productivity systems, and hardware support.</li>
					</ul>
				</div>

				<div class="pcv-item">
					<div class="pcv-item-head">
						<strong>Computer Instructor</strong>
						<span>Jul 2023 – Jun 2024</span>
					</div>
					<div class="pcv-org">Bahattin Yaldiz Yatimkhana Computer Lab</div>
					<ul>
						<li>Delivered hands-on training in computer literacy, MS Office, and Google Workspace to 60+ students.</li>
					</ul>
				</div>

				<div class="pcv-item">
					<div class="pcv-item-head">
						<strong>Freelance IT Specialist &amp; Designer</strong>
						<span>2021 – Present</span>
					</div>
					<div class="pcv-org">Fiverr (fiverr.com/users/siambillahf) &amp; Private Clients</div>
					<ul>
						<li>Completed 24+ international client orders in data management, product listing, and graphic design with Level One Seller quality performance.</li>
					</ul>
				</div>
			</section>

			<section class="pcv-section">
				<h2 class="pcv-heading"><?php esc_html_e( 'Education', 'siam-portfolio' ); ?></h2>
				<div class="pcv-edu-list">
					<div class="pcv-edu-row">
						<div><strong>M.A. in History &amp; Archaeology</strong> — Begum Rokeya University (BRUR)</div>
						<span>CGPA 3.42 &middot; 2018</span>
					</div>
					<div class="pcv-edu-row">
						<div><strong>B.A. in History &amp; Archaeology</strong> — Begum Rokeya University (BRUR)</div>
						<span>CGPA 3.39 &middot; 2017</span>
					</div>
					<div class="pcv-edu-row">
						<div><strong>Alim (General)</strong> — Paotana Fazil Madrasah (BMEB)</div>
						<span>GPA 5.00 &middot; 2012</span>
					</div>
					<div class="pcv-edu-row">
						<div><strong>Dakhil (General)</strong> — Paotana Fazil Madrasah (BMEB)</div>
						<span>GPA 5.00 &middot; 2010</span>
					</div>
				</div>
			</section>

			<section class="pcv-section">
				<h2 class="pcv-heading"><?php esc_html_e( 'Training & Certifications', 'siam-portfolio' ); ?></h2>
				<ul class="pcv-compact-list">
					<li><strong>Computer Basic &amp; ICT Application</strong> — Youth Training Centre, Lalmonirhat (181 Days, Grade A)</li>
					<li><strong>Freelancing &amp; Outsourcing Course</strong> — Youth Training Centre, Lalmonirhat (26 Days, Grade A)</li>
					<li><strong>Entrepreneurship Development Programme</strong> — BSCIC, Lalmonirhat (5 Days)</li>
					<li><strong>ICT &amp; Capacity Building for University Studies</strong> — Begum Rokeya University (1 Day)</li>
				</ul>
			</section>
		</div>

		<aside class="pcv-side">
			<section class="pcv-section">
				<h2 class="pcv-heading"><?php esc_html_e( 'Core Skills', 'siam-portfolio' ); ?></h2>
				<div class="pcv-skill-block">
					<strong>Web &amp; Scripting</strong>
					<p>HTML5, CSS3, JavaScript, WordPress, Blogger, Python, Google Apps Script</p>
				</div>
				<div class="pcv-skill-block">
					<strong>Design &amp; Video</strong>
					<p>Photoshop CC, Illustrator CC, Premiere Pro, After Effects, Audition CC, Canva, OBS</p>
				</div>
				<div class="pcv-skill-block">
					<strong>Marketing &amp; Data</strong>
					<p>SEO, Google Search Console, MS Excel, Word, PowerPoint, Google Workspace</p>
				</div>
				<div class="pcv-skill-block">
					<strong>IT &amp; Hardware</strong>
					<p>System Admin, Printer &amp; Photocopier Maintenance (Toshiba, Canon)</p>
				</div>
			</section>

			<section class="pcv-section">
				<h2 class="pcv-heading"><?php esc_html_e( 'Languages', 'siam-portfolio' ); ?></h2>
				<p class="pcv-side-text"><strong>Bengali:</strong> Native</p>
				<p class="pcv-side-text"><strong>English:</strong> Professional (Speaking, Reading, Writing)</p>
			</section>

			<section class="pcv-section">
				<h2 class="pcv-heading"><?php esc_html_e( 'Personal Details', 'siam-portfolio' ); ?></h2>
				<p class="pcv-side-text"><strong>Father:</strong> Md. Abdul Kader</p>
				<p class="pcv-side-text"><strong>DOB:</strong> 3 June 1995</p>
				<p class="pcv-side-text"><strong>Nationality:</strong> Bangladeshi</p>
				<p class="pcv-side-text"><strong>Marital Status:</strong> Single</p>
				<p class="pcv-side-text"><strong>Blood Group:</strong> B (+)</p>
			</section>

			<section class="pcv-section">
				<h2 class="pcv-heading"><?php esc_html_e( 'Reference', 'siam-portfolio' ); ?></h2>
				<p class="pcv-side-text"><strong>Md. Sohag Ali</strong></p>
				<p class="pcv-side-text">Lecturer, Dept. of History &amp; Archaeology</p>
				<p class="pcv-side-text">Begum Rokeya University, Rangpur</p>
				<p class="pcv-side-text">Mobile: +880 1915-663108</p>
			</section>
		</aside>
	</div>
</article>
