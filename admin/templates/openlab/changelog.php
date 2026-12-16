
		<div class="wrap about-wrap">
			<h1><?php printf( __( 'Welcome to Commons In A Box OpenLab %s', 'commons-in-a-box' ), cbox_get_version() ); ?></h1>

			<div class="about-text" style="min-height:90px;"><?php printf( __( 'Thank you for updating to the latest version!', 'commons-in-a-box' ), cbox_get_version() ); ?></div>

			<div class="cbox-badge">
				<img src="<?php echo esc_url( cbox_get_package_prop( 'badge_url' ) ); ?>" srcset="<?php echo esc_url( cbox_get_package_prop( 'badge_url_2x' ) ); ?> 2x" alt="<?php esc_attr_e( 'Badge', 'commons-in-a-box' ); ?>" />
			</div>

			<h2 class="nav-tab-wrapper">
				<a href="<?php echo self_admin_url( 'admin.php?page=cbox&whatsnew=1' ); ?>" class="nav-tab nav-tab-active">
					<?php _e( 'What&#8217;s New', 'commons-in-a-box' ); ?>
				</a>
				<a href="http://commonsinabox.org/project-team" class="nav-tab" target="_blank">
					<?php _e( 'Credits', 'commons-in-a-box' ); ?>
				</a>
			</h2>

			<div class="changelog">
				<h3><?php _e( 'Under the Hood', 'commons-in-a-box' ); ?></h3>

				<div class="feature-section col two-col">
					<ul>
						<li><?php esc_html_e( 'Commons In A Box now requires PHP 7.2 or higher.', 'commons-in-a-box' ); ?></li>
						<li><?php esc_html_e( 'Many of the plugin updates in this release are security releases. All sites are strongly encouraged to update.', 'commons-in-a-box' ); ?></li>
						<li><?php esc_html_e( 'After updating BuddyPress Group Email Subscription, unsubscribe links in previously sent emails no longer work, and group welcome emails are sent from the site\'s default address.', 'commons-in-a-box' ); ?></li>
						<li><?php esc_html_e( 'Fixed bug that caused dropdowns in the network toolbar, such as Friend Requests, to show incorrect items on certain pages.', 'commons-in-a-box' ); ?></li>
						<li><?php esc_html_e( 'Improved compatibility with Co-Authors Plus during site cloning. Bylines are updated to match the clone\'s content attribution setting, and authors who aren\'t users on the new site no longer appear in the Authors list.', 'commons-in-a-box' ); ?></li>
						<li><?php esc_html_e( 'Fixed CBOX toolbar styling on Gravity Forms Dashboard pages.', 'commons-in-a-box' ); ?></li>
						<li><?php esc_html_e( 'Added missing translation support in the network toolbar.', 'commons-in-a-box' ); ?></li>
					</ul>
				</div>
			</div>

			<div class="changelog">
				<h3><?php esc_html_e( 'Plugin Updates', 'commons-in-a-box' ); ?></h3>

				<div class="feature-section">
					<ul>
						<li>bbPress 2.6.24</li>
						<li>BP Classic 1.4.1</li>
						<li>BP Group Documents 2.1</li>
						<li>BuddyPress 14.5.7</li>
						<li>BuddyPress Docs 2.2.8</li>
						<li>BuddyPress Docs in Group 1.0.6</li>
						<li>BuddyPress Group Email Subscription 4.3.0</li>
						<li>Event Organiser 3.12.13</li>
						<li>PressForward 5.9.6</li>
					</ul>
				</div>
			</div>

			<div class="changelog">
				<h3><?php esc_html_e( 'Theme Updates', 'commons-in-a-box' ); ?></h3>

				<div class="feature-section">
					<ul>
						<li><?php esc_html_e( 'The homepage login box template is now loaded through the BuddyPress template stack, so it can be overridden.', 'commons-in-a-box' ); ?></li>
						<li><?php esc_html_e( 'The "Need Help?" section of the homepage login box is now hidden when the site has no Help page.', 'commons-in-a-box' ); ?></li>
						<li><?php esc_html_e( 'Translation and escaping improvements in the homepage login box.', 'commons-in-a-box' ); ?></li>
					</ul>
				</div>
			</div>

			<div class="return-to-dashboard">
				<?php printf( __( '<a href="%s">Return to the CBOX dashboard &rarr;</a>', 'commons-in-a-box' ), self_admin_url( 'admin.php?page=cbox' ) ); ?>
			</div>

		</div>
