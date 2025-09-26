<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>

<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
     
    <?php $__currentLoopData = $property_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $property_data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>     
    <url>        
        <loc><?php echo e(URL::to('properties/'.$property_data->slug.'/'.$property_data->id)); ?></loc>
        <changefreq>Daily</changefreq>
        <priority>0.8</priority>
     </url>        
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?> 
     
</urlset><?php /**PATH /home/dextragr/public_html/floorlocator/resources/views/pages/sitemap_property.blade.php ENDPATH**/ ?>