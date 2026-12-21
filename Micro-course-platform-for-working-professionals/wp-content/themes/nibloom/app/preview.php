<?php defined('ABSPATH') || exit;
/* The public course page, as it will look in the catalogue, for the instructor and moderators. */
$in_app=true;
?>
<p class="note preview-bar"><?=nbt_icon('eye',17)?><span><?=nb_course_live($course)?'This course is live. ':'Not public yet. '?>This is how the course page looks to learners.</span><a class="btn ghost sm" href="<?=esc_url(nb_app_url('course',$course->ID))?>">Back to editing</a></p>
<div class="preview-frame">
<?php require get_template_directory().'/view-course.php'?>
</div>
