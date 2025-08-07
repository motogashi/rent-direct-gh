<?php
global $theme;
$property_id = $_GET['vm'];
$eTitle = $theme->get_data("listing","id='$property_id'","title")." with ".$theme->get_data("listing","id='$property_id'","bathrooms")." Bathroom(s)";
$amount = $theme->get_data("listing","id='$property_id'","amount");
$data_in = "At ".$theme->get_data("listing","id='$property_id'","area")." going for ".number_format($amount,2)." GHS A Month";
$listing_img = $amount = $theme->get_data("listingPhotos","rental_id='$property_id'","img_url");
?>
<meta name="msapplication-TileImage" content="https://rentdirectgh.com/public/logo/logo-fav.png"/>
<link rel="icon" type="image/png" href="https://rentdirectgh.com/public/logo/logo-fav.png"/>

<link rel="canonical" href="https://rentdirectgh.com/users/view_property?vm=<?php echo $property_id; ?>"/>
<link rel='shortlink' href='https://rentdirectgh.com/users/view_property?vm=<?php echo $property_id; ?>'/>
<link rel='dns-prefetch' href='https://fonts.googleapis.com'/>

<meta property="og:title" content="<?php echo $eTitle?>">
<meta property="og:description" content="<?php echo strip_tags($data_in)?>">
<meta property="og:image" content="https://rentdirectgh.com/public/content/uploads/2015/04/<?php echo $listing_img?>">
<meta property="og:url" content="https://rentdirectgh.com/users/view_property?vm=<?php echo $property_id; ?>">
<meta name="twitter:card" content="https://rentdirectgh.com/public/content/uploads/2015/04/<?php echo $listing_img?>">
<meta name="twitter:title" content="<?php echo $eTitle?>">
<meta name="twitter:description" content="<?php echo strip_tags($data_in)?>">
<meta name="twitter:image" content="https://rentdirectgh.com/public/content/uploads/2015/04/<?php echo $listing_img?>">