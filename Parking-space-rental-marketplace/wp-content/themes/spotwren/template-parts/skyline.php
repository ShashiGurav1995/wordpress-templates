<?php
/** Original lakefront illustration. All coordinates are relative to the curb. */
defined( 'ABSPATH' ) || exit;
?>
<svg class="skyline" viewBox="0 0 900 420" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
	<defs>
		<linearGradient id="haze" gradientUnits="userSpaceOnUse" x2="900"><stop stop-color="white" stop-opacity="0"/><stop offset=".26" stop-color="white"/></linearGradient>
		<mask id="shore"><path d="M0 0h2400v460H0z" fill="url(#haze)"/></mask>
		<linearGradient id="roof" x2="0" y2="1">
			<stop stop-color="#ffda48"/><stop offset=".55" stop-color="#ffbf0e"/><stop offset="1" stop-color="#f69a00"/>
		</linearGradient>
		<linearGradient id="glass" x2=".25" y2="1"><stop stop-color="#2b4969"/><stop offset="1" stop-color="#0c213d"/></linearGradient>
		<linearGradient id="lake" x2="0" y2="1"><stop stop-color="#9ad4f7"/><stop offset="1" stop-color="#c7eafe"/></linearGradient>
		<pattern id="windows" width="10" height="12" patternUnits="userSpaceOnUse">
			<path d="M2 0v7" stroke="#fff" stroke-width="4" opacity=".45"/>
		</pattern>
		<pattern id="stripes" width="7" height="10" patternUnits="userSpaceOnUse"><path d="M0 0v10" stroke="#effaff" stroke-width="4" opacity=".5"/></pattern>
		<pattern id="floors" width="12" height="8" patternUnits="userSpaceOnUse"><path d="M0 1h12" stroke="white" stroke-width="3" opacity=".45"/></pattern>
		<g id="tree">
			<path fill="#2ba985" d="M-14-33C-52-24-71-60-53-82C-64-106-46-134-29-135C-24-171 16-175 25-144C47-142 56-120 49-101C78-65 47-29 17-35Z"/>
			<path fill="#147e71" d="M-49-41Q-19-33-9-61Q19-53 21-84Q46-84 49-101C79-61 48-27 14-34Q-31-25-49-41"/>
			<path fill="#62c88a" d="M-53-82C-64-106-46-134-29-135C-24-171 16-175 25-144Q-1-147-3-121Q-30-122-29-98Q-46-98-53-82"/>
			<path fill="#174362" d="M-6 0 0-134 6 0Z"/><path d="M-1-58 -26-89M1-76l28-34M0-98l-14-16" stroke="#174362" stroke-width="3" stroke-linecap="round"/>
		</g>
		<g id="bush">
			<path fill="#38ad87" d="M-60 0Q-60-23-36-21C-26-57 17-55 19-24Q49-37 56 0Z"/>
			<path fill="#08776e" d="M-45 0Q-42-12-26-9Q-16-32 4-17Q13-27 26-19Q42-20 50 0Z"/>
			<path d="M-20-29l-5-4m19 8 4-7m23 19 3-4" stroke="#93dd90" stroke-width="3" stroke-linecap="round"/>
		</g>
		<g id="wheel">
			<circle r="34" fill="#0d1d34"/><circle r="28" stroke="#25354e" stroke-width="2"/><circle r="23" fill="#98adbe"/>
			<circle r="20" fill="#26354b"/>
			<?php for ( $spoke = 0; $spoke < 360; $spoke += 72 ) : ?>
				<path transform="rotate(<?php echo (int) $spoke; ?>)" d="M-3 0 -8-19 -4-20 0-10 4-20 8-19 3 0Z" fill="#e0ebf5"/>
			<?php endfor; ?>
			<circle r="8" fill="#8396ac"/><circle r="5" fill="#20334b"/><circle r="2.5" fill="#dce8ef"/>
		</g>
		<path id="cloud" fill="white" d="M0 0Q3-12 26-10Q25-29 48-29C57-57 100-51 103-22Q122-26 128-9Q154-10 162 0Z"/>
		<path id="gull" stroke="#457fba" stroke-width="2.6" stroke-linecap="round" d="M0 0q7-2 12 5q4-9 12-10"/>
	</defs>
	<g class="clouds" opacity=".92">
		<use href="#cloud" transform="translate(163 94) scale(.78)"/>
		<use href="#cloud" transform="translate(290 175) scale(.6)"/>
		<use href="#cloud" transform="translate(618 100) scale(1.1)"/>
		<use href="#cloud" transform="translate(478 122) scale(.43)"/>
	</g>
	<g class="birds">
		<use href="#gull" transform="translate(302 75) rotate(6)"/>
		<use href="#gull" transform="translate(344 58) scale(.68)"/>
		<use href="#gull" transform="translate(348 94) rotate(14) scale(.5)"/>
	</g>
	<g mask="url(#shore)">
		<path fill="#d5eafb" d="M10 275v-26h23v-45h22v15h36v-35h19v57h60v-74h21v-15h29v57h37v-44h32v41h20v-80h31v30h30v-51h31v87h30v-79h27v38h86v-42h48v50h38v-26h33v24h70v-55h40v56h63v-22h70v147H10Z"/>
		<?php
		// Position, width, height and facade treatment for each tower.
		$towers = array(
			array( 60, 24, 55, 0 ), array( 100, 49, 75, 2 ), array( 144, 35, 100, 0 ),
			array( 185, 50, 73, 1 ), array( 215, 36, 118, 0 ), array( 264, 29, 82, 2 ),
			array( 293, 39, 97, 0 ), array( 331, 42, 138, 1 ), array( 383, 58, 107, 2 ),
			array( 486, 57, 147, 1 ), array( 544, 29, 103, 0 ), array( 604, 42, 155, 2 ),
			array( 636, 62, 104, 0 ), array( 696, 38, 141, 1 ), array( 744, 31, 117, 0 ),
			array( 788, 52, 181, 0 ), array( 871, 47, 98, 2 ),
		);
		foreach ( $towers as [ $x, $width, $height, $facade ] ) :
			$pattern = array( 'windows', 'stripes', 'floors' )[ $facade ];
			?>
			<g transform="translate(<?php echo (int) $x; ?> <?php echo 275 - $height; ?>)">
				<rect x="7" y="-6" width="17" height="6" fill="#a0c8eb"/>
				<rect width="<?php echo (int) $width; ?>" height="<?php echo (int) $height; ?>" fill="<?php echo $facade ? '#92bfea' : '#afd3f2'; ?>"/>
				<rect width="<?php echo (int) $width; ?>" height="<?php echo (int) $height; ?>" fill="url(#<?php echo esc_attr( $pattern ); ?>)"/>
				<rect x="<?php echo $width - 9; ?>" width="9" height="<?php echo (int) $height; ?>" fill="#589ada" opacity=".36"/>
			</g>
		<?php endforeach; ?>
		<path d="M426 99V20M451 96V20" stroke="#6299d0" stroke-width="2.5"/>
		<path d="M426 99V44M451 96V44" stroke="#6299d0" stroke-width="5"/>
		<path fill="#6ba5de" d="M391 275V153h12v-40h13V79h46v45h12v51h14v100Z"/>
		<path fill="url(#stripes)" d="M391 275V153h12v-40h13V79h46v45h12v51h14v100Z"/>
		<path d="M446 79h16v45h12v51h14v100h-42Z" fill="#437cc1" opacity=".56"/>
		<path d="M416 89h46m-59 43h71m-83 44h97" stroke="#588ec6" stroke-width="5"/>
		<path d="M572 117V56m26 61V56" stroke="#73a5d6" stroke-width="3"/>
		<path fill="#7aafdf" d="M555 275l11-170h38l11 170Z"/>
		<path d="m566 106 39 54h-42l46 52h-49l53 55m-9-161-41 54h43l-46 52h50l-53 55" stroke="#c8e3fa" stroke-width="2.6"/>
		<path fill="#9bc7ef" d="M325 275v-63h12v-13h32v76m92 0v-79h22v-11h18v90m195 0V173h44v102"/>
		<path d="M0 270h2300v59H0Z" fill="url(#lake)"/>
		<path d="M71 280h137m-91 10h61m-30 9h79m75-15h80m301 8h120" stroke="white" stroke-width="3"/>
		<use href="#tree" transform="translate(321 304) scale(.44)"/>
		<use href="#tree" transform="translate(359 308) scale(.61)"/>
		<use href="#tree" transform="translate(696 306) scale(.65)"/>
		<use href="#tree" transform="translate(758 309) scale(.87)"/>
		<use href="#tree" transform="translate(849 312) scale(1.46)"/>
		<use href="#tree" transform="translate(929 312) scale(1.1)"/>
		<path d="M0 303h2300v13H0z" fill="#deebf6"/>
		<path d="M0 312h2300v6H0z" fill="#a6c2df"/>
		<path d="M0 318h2300v142H0z" fill="#c0d6ec"/>
		<path d="M0 360h275l-95 100H0m810-100h1490v100H862" fill="#cce0f2"/>
		<path d="M303 330 207 406m510-76 86 76M119 384h819" stroke="#f7fbff" stroke-width="5"/>
		<use href="#bush" transform="translate(163 305) scale(.69)"/>
		<use href="#bush" transform="translate(212 305) scale(.92)"/>
		<use href="#bush" transform="translate(300 305)"/>
		<use href="#bush" transform="translate(712 305) scale(.93)"/>
		<use href="#bush" transform="translate(782 305) scale(.73)"/>
		<use href="#bush" transform="translate(870 305) scale(1.36)"/>
	</g>
	<g transform="translate(252 139)">
		<path d="M0 39v129" stroke="#2a506e" stroke-width="9"/>
		<path d="M-2 38v129" stroke="#6f92ad" stroke-width="4"/>
		<rect x="-36" width="76" height="81" rx="10" fill="#0b3898"/>
		<rect x="-38" width="75" height="80" rx="10" fill="#185bf1"/>
		<rect x="-34" y="4" width="67" height="72" rx="7" stroke="#fff" stroke-width="3"/>
		<path fill="white" fill-rule="evenodd" d="M-16 18h19a15 15 0 0 1 0 30H-5v14h-11ZM-5 27v12h8a6 6 0 0 0 0-12Z"/>
	</g>
	<g transform="translate(0 -8)">
	<g class="parked">
		<ellipse cx="504" cy="358" rx="226" ry="10" fill="#254668" opacity=".29"/>
		<ellipse cx="501" cy="355" rx="194" ry="7" fill="#254668" opacity=".53"/>
		<path d="M299 313h408v24l-9 5H323l-20-6Z" fill="#101d33"/>
		<path d="M299 326q-7-3-4-23l5-9 5-18q6-12 25-16l66-12 57-41q15-10 43-11l111 1q34 1 59 15l18 3 1 6-12 4 22 35 6 13v33l7 3-2 18-9 5h-23c-3-60-82-57-86 0H421c-3-61-83-58-86-1Z" fill="url(#roof)"/>
		<path d="M319 264q13-5 78-15l60-42q12-9 52-9l104 1 37 6-140-1q-32 0-47 8l-60 41Z" fill="#fff19c"/>
		<path d="M409 251 460 214q11-9 37-9h98q34 1 53 14l23 25-100 7-162 6Z" fill="#10203a"/>
		<path fill="url(#glass)" d="M436 248q-2-5 31-28 10-9 37-9h15l-5 36Zm96-37h56l11 33-67 3Zm69 0q35 2 47 17l11 12-47 3Z"/>
		<path fill="#75a5cc" opacity=".33" d="m446 240 50-29h15l-36 36-37 1Zm88-29h36l-36 34Zm39 0h7l-36 35h-7Zm34 1q20 2 29 7l-24 20Z"/>
		<path fill="#fff6cb" d="M411 257q191-3 260-13-81 15-260 13Z"/>
		<path d="m410 260-5 15 24 48 151-1 34-51-1-18M522 256l-1 66" stroke="#c6810c" stroke-width="1.5"/>
		<path d="M410 270q158-7 266-16L529 270Z" fill="#ffe270"/>
		<path d="m421 290 14 28h143l13-22-146 12Z" fill="#ed8b03"/>
		<path d="M436 312q97-1 145-10l-7 14Z" fill="#ffc500"/>
		<path d="M295 308h37l-5 18h-30Zm121 17h177v11H417Zm253-2 39-12-1 17-37 7Z" fill="#24364b"/>
		<path d="M439 331h131" stroke="#96a5af" stroke-width="3"/>
		<path d="M314 273q7-4 39-6l-14 16-34 4Z" fill="#1b3148"/>
		<path d="m314 274 34-5-16 11-24 3Z" fill="#f5fcff"/>
		<path d="M300 298h20l-6 10h-17Z" fill="#14223d"/>
		<path d="M660 254l32-3 10 19-19 1Z" fill="#a61224"/>
		<path d="m669 257 25-3 4 10h-16Z" fill="#ff4c38"/>
		<path d="M431 252h-21l-5-10q3-8 21-5l7 9Z" fill="#0c2139"/>
		<path d="M406 245q-1-10 15-9l7 8Z" fill="#ffcb19"/>
		<path d="M488 269h15m74-4h15" stroke="#603f13" stroke-width="4" stroke-linecap="round"/>
		<path d="M333 334a44 44 0 0 1 88 0m166 0a44 44 0 0 1 88 0" stroke="#25344a" stroke-width="9"/>
		<circle cx="377" cy="329" r="38" fill="#0b1725"/><circle cx="631" cy="329" r="38" fill="#0b1725"/>
		<g transform="translate(377 327)"><use class="tire" href="#wheel"/></g>
		<g transform="translate(631 327)"><use class="tire" href="#wheel"/></g>
	</g>
	</g>
</svg>
