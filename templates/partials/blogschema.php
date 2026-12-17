<?php global $pageData,$CCpu,$Main; ?>
<script type="application/ld+json">

{
  "@context": "https://schema.org",
  "@type": "BlogPosting",
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "<?= $GLOBALS['currentURL']; ?>"
  },
  "headline": "<?= $blog['title']; ?>",
  "description": "<?php echo substr(strip_tags($blog['text']), 0,1500); ?>",
  "image": "<?= $GLOBALS['blogurl'].$blog['image']; ?>",  
  "author": {
    "@type": "Person",
    "name": "London Busniess Travel",
    "url": "<?= $GLOBALS['weburl']; ?>"
  },
  "publisher": {
    "@type": "Organization",
    "name": "London Busniess Travel",
    "logo": {
      "@type": "ImageObject",
      "url": "<?= $GLOBALS['weburl']; ?>images/logo.png"
    }
  },
  "datePublished": "<?= date("Y-m-d", strtotime($blog['date'])); ?>",
  "dateModified": "<?= date("Y-m-d", strtotime($blog['date'])); ?>"
}

</script>