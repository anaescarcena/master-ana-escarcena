<?php
// Variables de servidor: no generan salida, por eso van antes del DOCTYPE.
$url   = "https://carlos.sanchezdonate.com/";
$theme = $url . "wp-content/themes/sanchezdonate/";
 
// Cuenta atrás calculada en el servidor: el HTML llega ya con el valor correcto.
$inicioMaster = new DateTime("2026-10-14 16:00:00", new DateTimeZone("Europe/Madrid"));
$restante     = $inicioMaster->getTimestamp() - time();
 
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>PRUEBA WPO</title>
<meta name="description" content="Prueba para una clase de WPO">
<link rel="canonical" href="<?php echo $url; ?>">
<meta name="robots" content="max-image-preview:standard">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preload" as="image" href="<?php echo $theme; ?>images/home/carlos-home-mobile.webp" media="(max-width: 495px) and (min-height: 226px)" fetchpriority="high">
<style>:root{--main:#8d096b;--secondary:#f4b61c;--white:#faf7fb;--light-grey:#ece9ed;--grey:#c0b6bd;--dark-grey:#7c767e;--black:#291825;--padding-cta:16px 24px;--padding-site:184px}body,main{overflow-x:hidden}body{margin:0;background:var(--white);font-family:"Source Sans 3",sans-serif}main{display:block}a,h1,h2,.heading2,.nombre,.enl{color:var(--main)}a,.enl{text-decoration:none;cursor:pointer}p{font-size:18px}h1,h2,h3,h4,h5,.heading,.h3{font-family:"Catamaran",sans-serif;font-weight:900}h1,h2,h3,h4,h5,.heading{text-transform:uppercase}h1{font-size:40px;margin:0}h4{font-size:20px;font-weight:400;padding-left:8px}h2,h3,.heading2{margin-bottom:24px;line-height:1.2}h2,.heading2{margin-top:0;font-size:36px;font-weight:900}.h3{font-weight:600;font-size:16px;letter-spacing:.5px;line-height:21px}h3{margin-top:16px;font-size:24px;font-weight:200}.black-bg{background:var(--black);color:var(--white)}.header-anuncio{display:flex;height:72px;justify-content:space-around;align-items:center;padding:0 16px}.header-anuncio div{flex:1;text-align:center}div#countdowncarlos{width:375px;color:var(--white)}.header-banner-frase{font-size:14px;font-weight:900;line-height:21px;text-align:center;letter-spacing:.78px}.header-comprar{padding:4px 0;width:48px;height:19px;display:flex;align-items:center;justify-content:center}.cta,.cta1,.cta2,.empty-cta{padding:var(--padding-cta);font-weight:900;border:solid var(--main-cta) 2px;cursor:pointer;width:148px;text-align:center}a.cta,.ctaofusqued{margin:16px auto;display:block;cursor:pointer;background:var(--secondary);color:var(--black);width:fit-content;min-width:80px}.absolute-navbar{position:absolute;width:100%}.navbar-header{display:flex;justify-content:flex-end;height:72px;align-items:center}.navbar-header ul{display:flex;flex-wrap:nowrap;justify-content:space-evenly;align-content:space-around;align-items:center}.navbar-header:before{background:var(--main);color:var(--white);clip-path:polygon(91%0,100%0,100% 100%,0 2034%);content:"";width:1496px;height:72px;position:absolute;z-index:-10}.fixed-navbar{background:var(--white);position:fixed;width:100%;box-shadow:0 10px 15px -3px rgb(0 0 0/5%),0 4px 6px -2px rgb(0 0 0/5%);z-index:10;top:0;max-width:100vw}.navbar-logo{background:var(--main);position:absolute;height:200px;left:0;width:184px;top:0;display:flex;clip-path:polygon(0 0,100%0,52% 100%,48% 100%);justify-content:space-around;z-index:5}img#logo-carlos{width:56px;margin-top:-32px}.nombre{font-family:"Catamaran",sans-serif;left:200px;position:absolute;display:flex;justify-content:space-around;font-size:40px;font-weight:200;top:8px}ul#main-navbar li{display:block}ul#main-navbar a{color:var(--main);text-decoration:none}ul#main-navbar li a{font-family:"Source Sans 3",sans-serif;text-transform:uppercase;font-weight:600;font-size:16px;cursor:pointer;padding:8px 20px 8px 24px;margin-right:20px;background:url(/wp-content/themes/sanchezdonate/images/complements/triangulo.svg)no-repeat;background-position-y:center;background-position-x:8px}ul#main-navbar li a:hover{text-shadow:0 0 20px var(--black);background-color:var(--main);color:var(--white)}ul#login-navbar{padding-right:80px}ul#login-navbar li{display:list-item;list-style-type:disc}ul#login-navbar a,ul#login-navbar li,.fixed-navbar #login-navbar a,.fixed-navbar #login-navbar li{color:var(--white)}ul#login-navbar a{text-decoration:none}#mobile-nab{display:none}.mobile-toggle{display:none;border:0;padding:0;cursor:pointer}.homelayout:before{background:var(--main);position:absolute;clip-path:polygon(90%0,100%0,100% 100%,0 230%);width:100%;height:100vh;z-index:-10;content:""}section{margin:auto;padding:0 var(--padding-site)}section#cover{height:100vh;min-height:304px;display:flex;align-items:center}.cover-fragment{width:50%}.decorative{width:60%;height:24px;background:var(--secondary);background:linear-gradient(135deg,var(--secondary)0,var(--secondary) 10%,var(--main) 10%,var(--main) 100%)}@media (min-width:2080px){:root{--padding-site:400px}ul#main-navbar{margin-right:32px;width:100%;display:flex;justify-content:flex-end;margin-left:600px}.homelayout:before{max-width:2000px;right:0}}@media (min-width:1680px){ul#main-navbar{margin-right:32px}}@media (min-width:1200px) and (max-width:1360px){:root{--padding-site:160px}.homelayout:before{clip-path:polygon(87%0,100%0,100% 100%,0 173%)}}@media (max-width:1230px){#menu-togle{display:block;position:fixed;height:80px;width:80px;right:40px;bottom:10%;z-index:11;border-radius:100%;box-shadow:var(--black) -1px 3px 20px 0;background-color:var(--secondary);background-image:url(/wp-content/themes/sanchezdonate/images/complements/mob-menu.svg);background-repeat:no-repeat;background-position:center;background-size:56%}.homelayout:before{clip-path:polygon(115%0,100%0,100% 100%,0 200%)}ul#main-navbar{display:none}:root{--padding-site:120px}.navbar-logo{width:120px;height:160px}img#logo-carlos{width:42px}}@media (min-width:1230px) and (max-width:1370px){.nombre{font-size:28px;top:12px;left:180px}ul#main-navbar li a{padding:6px 18px 6px 22px;margin-right:18px}}@media (max-width:950px){.header-anuncio{flex-direction:column;height:136px;justify-content:space-evenly}.header-comprar .cta{height:16px;padding:16px;display:flex;align-items:center;justify-content:space-around;margin:0 auto;min-width:max-content}}@media (min-width:495px) and (max-width:637px){.nombre{left:120px;font-size:32px}}@media (max-width:495px) and (min-height:226px){main.homelayout section#cover{height:800px}main.homelayout section#cover .cover-fragment{margin-top:240px}.home-picture-mobile{background-image:url(/wp-content/themes/sanchezdonate/images/home/carlos-home-mobile.webp);height:300px;background-size:cover;position:absolute;top:216px;width:360px;background-repeat:no-repeat;background-position:center;margin:auto;max-width:95%}}@media (max-width:494px){.navbar-header:before,nav.navbar-header{background:var(--main)}section{max-width:100%;overflow:hidden}.header-banner-frase{display:flex;align-items:center}.header-countdown{display:none}.navbar-logo{width:auto;height:72px;clip-path:none;background:0 0;justify-content:unset;left:16px;position:inherit}main{padding-top:72px}img#logo-carlos{width:30px;height:auto;margin-right:-16px;margin-top:8px}:root{--padding-site:8px}h1{font-size:32px}h2,.heading2{font-size:26px}.cover-fragment{width:100%}.homelayout:before{content:none}#menu-togle{height:48px;width:48px;right:24px;bottom:5%}.navbar-header:before{clip-path:polygon(32%0,100%0,100% 100%,0 208%);width:200px}ul#login-navbar{padding-right:16px}.navbar-header{justify-content:space-between}nav.navbar-header.fixed-navbar{display:flex;flex-direction:row}.nombre{top:0;color:var(--white);left:8px;position:inherit;display:flex;align-items:center;padding-left:8px;font-weight:400;font-size:18px}a#main-link-home{flex-grow:initial;display:flex;flex-direction:row-reverse;justify-content:space-between;width:50%}}.white-bg{background:var(--white)!important;color:var(--black)}.main-bg{background:var(--main);color:var(--white)}.cta-bg,.cta1{background:var(--main-cta);color:var(--white)}.rrss-bg{background:var(--grey);color:var(--white)}.secondary-bg{background:var(--secondary)}.grey-bg{background:var(--light-grey)!important}.dark-gray-bg{background-color:var(--grey)}.purple-text{color:var(--main)}.secondary{color:var(--secondary)}.light-gray-color{color:var(--grey)}.bold{font-weight:900}.center{text-align:center}.margin-0{margin:0}.margin-bottom-nule{margin-bottom:8px}.revert{flex-direction:row-reverse}.displaynone{display:none!important}.dblock{display:block!important}.subtitulo{margin-top:16px;font-size:24px;font-weight:200;color:inherit}.heading,.namewidget{text-transform:uppercase}section#simon-sinek{padding-top:80px;padding-bottom:80px;height:fit-content;background:var(--light-grey);display:flex;align-items:flex-start;flex-direction:column}.smsn-fragment{margin-bottom:160px;display:flex;align-items:center;justify-content:space-between;align-content:space-between}.static-img{width:496px;max-width:100%;height:auto;filter:drop-shadow(2px 4px 6px var(--black))}.smsn-img img.static-img{width:600px;max-width:none}.center-spacing{width:88px}.freepad{padding:48px var(--padding-site)}section.homeposts{padding:3em var(--padding-site)}.homepostdisplayer{display:flex;flex-wrap:wrap;justify-content:space-evenly;align-items:flex-start}.excerpt-post{max-width:350px;margin-bottom:32px}.posts-picture{position:relative;z-index:0;overflow:hidden;width:350px;height:200px;background:var(--grey);display:flex;align-items:flex-end;justify-content:flex-end}.posts-picture img{position:absolute;top:0;left:0;width:100%;height:100%;object-fit:cover;z-index:-1}.posts-picture:before{clip-path:polygon(99%0,100%0,100% 100%,0 120%);background-color:#8d096beb;content:"";width:350px;height:200px;position:absolute;top:0;left:0;color:var(--white);z-index:0;transition:clip-path 2s ease-in,transform 2s ease-in}.posts-picture:hover:before{clip-path:polygon(150%0,100%0,100% 99%,0 225%)}.masinfo-text{font-family:"Catamaran",sans-serif;color:var(--white);text-transform:uppercase;margin:24px;padding:8px;font-weight:800;z-index:1;transition:background 2s}.posts-picture:hover>.masinfo-text{background:var(--secondary)}.posts-h2{font-family:"Catamaran",sans-serif;font-weight:800;font-size:32px;margin-top:24px;margin-bottom:24px;text-transform:uppercase;line-height:1.2}.entry{color:var(--black)}.expand-menu{position:fixed;background:var(--main);margin:0;padding:16px;width:169px;height:100vh;top:72px;display:flex!important;flex-direction:column;right:0;align-items:flex-start!important;z-index:11}#close-menu{border:0;padding:0;cursor:pointer}ul#main-navbar-movile li{list-style:none}ul#main-navbar-movile li a{background:url(/wp-content/themes/sanchezdonate/images/complements/triangulo.svg)no-repeat;padding:8px 20px 8px 24px;margin-right:20px;background-position-y:center;background-position-x:8px;text-transform:uppercase;display:block;color:var(--white)}li.masternavm{border:1px solid var(--secondary)}a[href^="http:"],a[target=_blank]:not(.cta):not(.rrss-vector)::after{background-size:1em;background-position-y:center;background-repeat:no-repeat}a[target=_blank]:not(.cta):not(.rrss-vector)::after{padding-right:1em;background-image:url(/wp-content/themes/sanchezdonate/images/favicon/link.svg);margin-left:4px;content:""}a[href^="http:"]{padding-right:1.5em;background-image:url(/wp-content/themes/sanchezdonate/images/complements/candado-r.svg);background-position-x:right}#main-footer{height:calc(100vh - 128px);display:flex;flex-direction:column;justify-content:space-around;margin:auto;padding:0 var(--padding-site)}#primaryfooter.row-elements{display:flex;align-items:stretch;flex-direction:row;justify-content:space-between;align-content:space-between;padding:0}.footer-column{max-width:24%}.title-footer{display:flex}.title-footer img{height:120px;margin:auto}.footer-column .title-column{margin-top:0;margin-bottom:24px}.titlesfooter{font-family:"Catamaran",sans-serif;font-size:16px;font-weight:700}.frase-footer p{font-size:16px;line-height:1.2;text-transform:uppercase}.post-footer ul,ul.footer-list{text-transform:uppercase;list-style:none;padding-left:0;font-size:12px}ul.footer-list li{white-space:nowrap;overflow:hidden;text-overflow:ellipsis;margin:8px 0;font-size:14px}.post-footer ul a,ul.footer-list a{color:var(--white);text-decoration:none}ul.footer-list a:hover{color:var(--secondary)}.post-footer ul a:hover{color:var(--main)}.footer-column input[type=text]{padding:5px 15px;width:160px;font-family:"Catamaran",sans-serif;border-radius:4px;border:0}.newsletter-monhly{margin-bottom:16px;font-size:14px}.post-footer ul,.sib_signup_box_inside_2{display:flex}.footer-column .send-icon{display:contents}.footer-column .send-icon input{background:var(--main);padding:3px 7px 5px;color:var(--white);border:0;font-weight:400;cursor:pointer}.sib_loader{position:absolute;display:none}input.sib-NAME-area,input.sib-email-area{margin:0;padding:0;background:no-repeat;width:100%;border:0;border-bottom:1px solid var(--main)!important;padding-top:16px!important;margin-bottom:16px!important}input.sib-email-area{margin-bottom:0!important;color:var(--white);font-size:16px}input:focus-within,select:focus-within,textarea:focus-within{outline:-webkit-focus-ring-color auto 0}form#sib_signup_form_2 p.sib-alert-message{padding:6px 12px;margin-bottom:20px;border:1px solid transparent;border-radius:4px;box-sizing:border-box}form#sib_signup_form_2 p.sib-alert-message-error{background-color:#f2dede;border-color:#ebccd1;color:#a94442}form#sib_signup_form_2 p.sib-alert-message-success{background-color:#dff0d8;border-color:#d6e9c6;color:#3c763d}form#sib_signup_form_2 p.sib-alert-message-warning{background-color:#fcf8e3;border-color:#faebcc;color:#8a6d3b}.sib-multi-lists.sib_error{color:#a94442}.rrss-footer{display:flex;align-items:flex-end;justify-content:space-around}.rrss-footer a{cursor:pointer;width:80px;height:80px;display:flex;flex-direction:column;align-items:center;align-content:stretch;justify-content:space-between;text-align:center;padding:8px}.rrss-footer a:hover{border:solid 1px var(--main);padding:7px}img.rrss-picture{width:50px}.single-rrss{font-family:"Catamaran",sans-serif;color:var(--white);font-weight:600;font-size:12px}section#post-footer{height:56px}section#post-footer .container{padding:8px 0}.post-footer{display:flex;justify-content:space-around}.post-footer ul li{margin-right:64px;line-height:1;text-align:center}div#cookie-notice{display:none}.cookie-notice-visible{position:fixed;bottom:0;z-index:10;min-height:112px;display:flex!important;align-items:center;background:var(--black);padding:0 32px;margin:auto;width:calc(100% - 64px)}.cookie-notice-container{margin:auto;display:flex;flex-direction:column}span#cn-notice-buttons{display:flex;justify-content:center}span#cn-notice-buttons a{margin:8px;padding:8px;color:var(--white)}span#cn-close-notice{width:24px;height:24px;cursor:pointer;position:absolute;right:8px;background:var(--black);border-radius:100%}span#cn-close-notice:before{background:url("data:image/svg+xml,%3Csvg width='24' height='24' stroke-width='1.5' viewBox='0 0 24 24' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M6.75827 17.2426L12.0009 12M17.2435 6.75736L12.0009 12M12.0009 12L6.75827 6.75736M12.0009 12L17.2435 17.2426' stroke='white' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E")center no-repeat;content:"";width:24px;height:24px;position:absolute}a#cn-accept-cookie{background-color:var(--secondary)!important;color:var(--black)!important}a#cn-more-info,a#cn-refuse-cookie{background-color:var(--black)!important}::selection{background:var(--main);color:var(--white);text-shadow:none}*{scrollbar-color:#8d096b #ece9ed}::-webkit-scrollbar{width:16px}::-webkit-scrollbar-track{background:#ece9ed}::-webkit-scrollbar-thumb{background-color:#8d096b}@media (min-width:2080px){.smsn-fragment,section#simon-sinek{align-items:center}}@media (min-width:1680px){.smsn-text{max-width:50vw}}@media (max-width:1230px){.smsn-fragment{flex-direction:column}.smsn-text{margin-bottom:32px}#close-menu{border-radius:100%;box-shadow:var(--black) -1px 3px 20px 0;background:var(--secondary);width:32px;height:32px;background-image:url(/wp-content/themes/sanchezdonate/images/complements/close.svg);background-repeat:no-repeat;background-position:center;background-size:56%}.mobilepanel{display:flex;flex-direction:row-reverse;align-items:flex-end}section#post-footer .container,ul#main-navbar-movile{padding:0}ul.submobile{padding-left:16px}.post-footer nav ul{margin:inherit}}@media (max-width:1119px){.title-footer img{height:80px}#primaryfooter.row-elements{flex-direction:column;align-items:center;text-align:center;margin-bottom:8px;margin-top:8px}.footer-column{max-width:initial}.footer-column .title-column{margin-top:24px;margin-bottom:0}section#post-footer{display:flex;flex-direction:row;align-items:center;justify-content:space-evenly}}@media (max-width:865px){.post-footer nav ul{margin:0;display:flex;flex-direction:column;align-items:center;text-align:center}section#post-footer{height:auto;background:var(--light-grey)}.post-footer ul li{margin:8px 0;font-size:12px;font-weight:bolder}.post-footer ul a{color:var(--black);text-decoration:none}}@media (min-width:495px) and (max-width:800px){.static-img{width:296px}.smsn-img img.static-img{width:100%}}@media (max-width:494px){nav#navbar-mobile{max-width:100%}.navbar-mobile{width:128px}ul#main-navbar-movile{font-size:14px}ul#main-navbar-movile li{margin:4px 0}.entry,.posts-h2,section#simon-sinek{text-align:center}.masinfo-text{display:none}.static-img{max-width:80%!important}.smsn-fragment{margin-bottom:66px}.posts-h2{font-size:20px}.entry{width:264px;max-width:264px;margin-top:-1em;margin-bottom:8px}.posts-picture,.posts-picture:before{width:200px!important;height:114px!important;display:flex}.posts-picture:before{clip-path:polygon(150%0,100%0,100% 99%,0 225%)!important}.excerpt-post a{display:flex;flex-direction:column;align-items:center}#main-footer{height:auto}#primaryfooter.row-elements{margin-top:24px;margin-bottom:24px}.rrss-footer{flex-wrap:wrap}}@media (min-width:495px) and (max-width:1120px){#main-footer{height:auto}}@media (max-height:760px) and (max-width:1120px){#main-footer{height:auto}}</style>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Catamaran:wght@200..900&family=Source+Sans+3:wght@300..900&display=swap" media="print" onload="this.media='all'">
<link rel="stylesheet" href="<?php echo $theme; ?>carlos/css/footer-effects.css" media="print" onload="this.media='all'">
<noscript>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Catamaran:wght@200..900&family=Source+Sans+3:wght@300..900&display=swap">
<link rel="stylesheet" href="<?php echo $theme; ?>carlos/css/footer-effects.css">
</noscript>
<script src="<?php echo $theme; ?>scripts/copy.js?06" defer></script>
<script src="<?php echo $theme; ?>scripts/tracks.js" defer></script>
<link rel="prefetch" href="<?php echo $theme; ?>scripts/category.js" as="script">
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "ProfessionalService",
  "name": "Asdrubal",
  "url": "<?php echo $url; ?>asdrubal/",
  "logo": "<?php echo $theme; ?>images/branding/logo-elementos-independientes/Simbolo/PNG/simbolo-punica-negropunica.png",
  "slogan": "Para optimizar una web hay que entender como funciona una web",
  "location": {
    "@type": "VirtualLocation",
    "url": "<?php echo $url; ?>servicios-seo/"
  },
  "taxID": "E09852096",
  "vatID": "E09852096",
  "sameAs": [
    "https://www.crunchbase.com/organization/asdrubal",
    "https://www.linkedin.com/company/asdrubal-seo/",
    "https://www.facebook.com/asdrubalCB"
  ],
  "founder": [
    {
      "@type": "Person",
      "name": "PRUEBA WPO",
      "jobTitle": "SEO Técnico",
      "image": "<?php echo $theme; ?>images/sobre-mi/sobre-carlos.png",
      "url": "<?php echo $url; ?>sobre-mi/",
      "nationality": "ES",
      "sameAs": [
        "https://www.linkedin.com/in/carlos-sanchez-donate/",
        "https://discord.gg/JKNy6hTG3d",
        "https://www.twitch.tv/carlos_sanchez_donate",
        "https://twitter.com/SEO_Tecnico"
      ]
    },
    {
      "@type": "Person",
      "name": "Roberto",
      "jobTitle": "SEO Técnico",
      "nationality": "ES",
      "sameAs": ["https://www.linkedin.com/in/roberto-martinez-gonzalez/"]
    }
  ]
}
</script>
<meta property="og:type" content="website">
<meta property="og:title" content="PRUEBA WPO | El SEO Técnico">
<meta property="og:description" content="Prueba para una clase de WPO">
<meta property="og:url" content="<?php echo $url; ?>">
<meta property="og:image" content="<?php echo $url; ?>wp-content/uploads/carlos-sanchez.jpeg">
<meta property="og:image:alt" content="PRUEBA WPO el mejor SEO Técnico">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:site" content="@SEO_Tecnico">
<meta name="twitter:creator" content="@SEO_Tecnico">
<link rel="icon" type="image/x-icon" href="<?php echo $theme; ?>images/favicon/favicon.ico">
<link rel="icon" type="image/png" sizes="300x300" href="<?php echo $theme; ?>images/favicon/favicon.png">
<link rel="apple-touch-icon" href="<?php echo $theme; ?>images/favicon/favicon.png">
<link rel="alternate" type="application/rss+xml" href="<?php echo $url; ?>feed/">
<link rel="alternate" type="application/atom+xml" href="<?php echo $url; ?>feed/atom/">
<meta name="author" content="PRUEBA WPO">
<link rel="author" type="text/plain" href="<?php echo $theme; ?>complements/humans.txt">
</head>
<body>
<header>
  <div class="header-anuncio black-bg">
    <div class="header-countdown">
      <div id="countdowncarlos" data-fin="<?php echo $inicioMaster->getTimestamp() * 1000; ?>"><?php if ($restante > 0): ?>Comenzamos en: <time><?php printf('%dd %dh %dm %ds', intdiv($restante, 86400), intdiv($restante % 86400, 3600), intdiv($restante % 3600, 60), $restante % 60); ?></time><?php else: ?>¡Ha comenzado la formación!<?php endif; ?></div>
    </div>
    <div class="header-banner-frase">PLAZAS LIMITADAS</div>
    <div class="header-comprar"><a class="cta" href="<?php echo $url; ?>master-seo-tecnico/">Máster de SEO Técnico</a></div>
  </div>
  <div class="absolute-navbar">
    <nav class="navbar-header" aria-label="Menú principal">
      <a href="<?php echo $url; ?>" id="main-link-home">
        <div class="navbar-logo"><img id="logo-carlos" src="<?php echo $theme; ?>images/sanchez-white-seo.svg" alt="Carlos Sanchez Logo" width="56" height="190"></div>
        <div class="nombre">PRUEBA WPO</div>
      </a>
      <ul id="main-navbar">
        <li><a href="<?php echo $url; ?>">Inicio</a></li>
        <li><a href="<?php echo $url; ?>servicios-seo/">Servicios</a></li>
        <li><a href="<?php echo $url; ?>recursos/">Recursos</a></li>
        <li><a href="<?php echo $url; ?>master-seo-tecnico/">Máster</a></li>
        <li><a href="<?php echo $url; ?>sobre-mi/">Sobre mí</a></li>
        <li id="helpme"><a href="<?php echo $url; ?>seo-avanzado/">Blog</a></li>
      </ul>
      <ul id="login-navbar">
        <li><a href="<?php echo $url; ?>contacto/">Contacto</a></li>
      </ul>
    </nav>
  </div>
  <div id="mobile-nab" class="navbar-mobile">
    <nav id="navbar-mobile" class="mobile-ulbar-tcs" aria-label="Menú móvil">
      <div class="mobilepanel">
        <button id="close-menu" class="close-menu" type="button" aria-label="Cerrar menú"></button>
      </div>
      <ul id="main-navbar-movile">
        <li><a href="<?php echo $url; ?>">Inicio</a></li>
        <li><a href="<?php echo $url; ?>servicios-seo/">Servicios</a></li>
        <li><a href="<?php echo $url; ?>recursos/">Recursos</a></li>
        <li class="masternavm"><a href="<?php echo $url; ?>master-seo-tecnico/">Máster</a></li>
        <li><a href="<?php echo $url; ?>sobre-mi/">Sobre mí</a></li>
        <li><a href="<?php echo $url; ?>seo-avanzado/">Blog</a></li>
      </ul>
    </nav>
  </div>
  <button id="menu-togle" class="mobile-toggle" type="button" aria-label="Abrir menú" aria-controls="mobile-nab" aria-expanded="false"></button>
</header>
<main class="homelayout">
  <section id="cover">
    <div class="home-picture-mobile"></div>
    <div class="cover-fragment">
      <h1>La web de SEO técnico</h1>
      <div class="cover-text">
        <p>El <strong>SEO técnico</strong> es la rama del SEO que utiliza la <strong>programación</strong> y el funcionamiento de la web a su favor para mejorar el rendimiento en los <strong>motores de búsqueda</strong>.</p>
        <p>Esta especialidad del posicionamiento web tiene una <strong>base sólida</strong> donde todo tiene una <b>explicación lógica</b>.</p>
      </div>
      <div class="decorative"></div>
    </div>
  </section>
  <section id="simon-sinek">
    <div class="smsn-fragment">
      <div class="smsn-text">
        <h2>El posicionamiento diferenciador</h2>
        <div class="cover-text">
          <p>Si eres una persona a la que le mueve la curiosidad y siempre quiere saber el por qué de las cosas, es bastante posible que te apasione esta forma de trabajar el SEO.</p>
          <p>El SEO es muy conocido por la palabra <b>depende</b>. Esto es debido a la gran cantidad de posibilidades que acaban conllevando a una consecuencia u otra.</p>
          <p>Un especialista en SEO Técnico conoce todas estas <b>variables</b> y de acuerdo a estas puede determinar cuales son las mejores implementaciones y estrategias.</p>
          <p>El truco para saber trabajar en este apasionante mundo es tener unas bases sólidas y entender el funcionamiento desde el principio. No hay estrategias mágicas, ni es extrapolable lo que ha dicho un experto en SEO para todas las situaciones.</p>
          <p>Sea para mejorar una web o para aprender más, déjame <a href="<?php echo $url; ?>contacto/">acompañarte en este proceso</a> y mostrarte lo reconfortante que puede llegar a ser el SEO Técnico.</p>
        </div>
        <div class="decorative"></div>
      </div>
      <div class="center-spacing"></div>
      <div class="smsn-img">
        <picture>
          <source srcset="<?php echo $theme; ?>images/home/carlos-seo.webp" type="image/webp">
          <img class="static-img" src="<?php echo $theme; ?>images/home/carlos-seo.png" alt="Carlos Sanchez SEO" width="600" height="600" loading="lazy" decoding="async">
        </picture>
      </div>
    </div>
    <div class="smsn-fragment revert">
      <div class="smsn-text">
        <h2>Especializarse en SEO Técnico</h2>
        <div class="cover-text">
          <p>Optimizar para SEO de forma técnica no consiste en tocar 4 plugins. Sino en entender la base de una web, comprender como rastrea un buscador y facilitarle su proceso para entender una web y su contenido.</p>
          <p>Para trabajar en proyectos grandes hay que saber de tecnologías robustas y avanzadas ya que, CMS como WordPress a menudo son incapaces de soportarlos. <b>Se puede hacer SEO sin WordPress</b>.</p>
          <p><a href="<?php echo $url; ?>seo-avanzado/">Con conocimientos avanzados</a>, se puede manejar y <strong>optimizar para SEO cualquier tipo de Web</strong>. Independientemente de la tecnología que se use.</p>
          <p>Si quieres obtener buenos resultados en Marketing, no hagas exactamente lo mismo que los demás. Pero para poder actuar diferente con éxito, tienes que tener conocimiento.</p>
        </div>
        <div class="decorative"></div>
      </div>
      <div class="center-spacing"></div>
      <div class="smsn-img">
        <picture>
          <source srcset="<?php echo $theme; ?>images/home/code-seo-laravel.webp" type="image/webp">
          <img class="static-img" src="<?php echo $theme; ?>images/home/code-seo-laravel.png" alt="Códigos de Seo técnico" width="600" height="600" loading="lazy" decoding="async">
        </picture>
      </div>
    </div>
    <div class="smsn-fragment">
      <div class="smsn-text">
        <h2>Mejorar en lo laboral</h2>
        <div class="cover-text">
          <p>El SEO técnico está en auge y ha venido para quedarse, actualmente <b>es un reto para las empresas encontrar un SEO Técnico</b>.</p>
          <p>Esto me ha permitido <b>elegir</b> mis <b>condiciones de trabajo</b> a lo largo de mi recorrido laboral, no solo es un sector apasionante, si no que tiene mucha demanda.</p>
          <p>La mayor parte de empresas necesitan SEOs que sepan trabajar con distintas tecnologías. Es un elemento diferenciador que se suele valorar.</p>
          <p>En esta web tendrás toda la información necesaria a tu alcance y un <a href="<?php echo $url; ?>recursos/">conjunto de herramientas</a> para facilitarte las tareas.</p>
        </div>
        <div class="decorative"></div>
      </div>
      <div class="center-spacing"></div>
      <div class="smsn-img">
        <img class="static-img" src="<?php echo $theme; ?>images/home/datos-mejora.png" alt="Datos de Consultor de SEO Tecnico" width="600" height="600" loading="lazy" decoding="async">
      </div>
    </div>
  </section>
  <section id="masterme" class="freepad" data-nosnippet>
    <div class="center">
      <div class="heading heading2">No se te da mal el SEO Técnico</div>
      <p><b>Te falta mi máster</b>. Accede a una formación avanzada que te permitirá aplicar e implementar SEO en cualquier tipo de WEB</p>
      <a class="cta" href="<?php echo $url; ?>master-seo-tecnico/">¡Accede al Máster de SEO Técnico!</a>
    </div>
  </section>
  <section class="grey-bg freepad">
    <h2>El SEO Técnico</h2>
    <p>El SEO Técnico es una rama o especialización avanzada del SEO, donde se funden los conocimientos de SEO y programación.</p>
    <p>Ciertos campos, como las correctas implementaciones de canonicals, <a href="<?php echo $url; ?>articulo/implementacion-hreflang/">hreflang</a>, <a href="<?php echo $url; ?>recursos/redirecciones-servidor/">redirecciones</a>, sitemaps, <a href="<?php echo $url; ?>seo-avanzado/metaetiquetas/">metaetiquetas</a>, <a href="<?php echo $url; ?>articulo/hacer-robots-txt/">robots.txt</a> y <a href="<?php echo $url; ?>seo-avanzado/rendimiento-velocidad/">mejoras del rendimiento y velocidad de la web</a> entre otros. Quedan en terreno de nadie cuando el SEO no sabe realizarlas y el programador no entiende las necesidades de los motores de búsqueda.</p>
    <p>Aquí es donde entra en juego el SEO Técnico, especialidad cada vez más demandada por todo tipo de empresas. Especialmente las más potentes.</p>
    <p>Si bien un <strong>programador</strong> tiene amplios conocimientos en programación, sus conocimientos suelen ir enfocados en la <strong>funcionalidad</strong>, pero no en el entendimiento de una web de cara a los motores de búsqueda. Por otro lado un <strong>SEO</strong> genérico suele tener problemas a la hora de entender como funcionan los rastreadores o las propias webs o realizar cualquier tipo de <strong>implementación</strong> por esa carencia de conocimiento técnico.</p>
    <p>Un SEO para considerarse SEO Técnico debe entender los fundamentos de una web, como funciona esta y como funcionan los rastreadores. Debe saber como funcionan distintas tecnologías y sacar su potencial y adaptarlo para obtener los mejores resultados en los motores de búsqueda.</p>
    <p>Debido a la gran curva de aprendizaje que tiene esta rama del SEO, no es habitual encontrar SEOs con esta especialidad, por lo que sigue habiendo una gran demanda de SEO insatisfecha tanto en España como en el resto del mundo. Ya que la polivalencia y eficacia que tiene un SEO Técnico es deseada en cualquier lugar. No solo por los resultados que se consiguen, sino por la velocidad con la que se sacan las tareas hacia delante.</p>
    <h2>Tu SEO de referencia</h2>
    <p><a title="Por si te preguntas quien soy" href="<?php echo $url; ?>sobre-mi/">Soy PRUEBA WPO</a>, conmigo aprenderás a hacer SEO desde la programación, entendiendo cual es cada acción desde la base y por qué funciona.</p>
    <p>Tengo una amplia experiencia posicionando en gran variedad de empresas internacionales, con todo tipo de tecnologías y peculiaridades.</p>
    <p>En esta web tengo la intención de ahorrarte la curva de aprendizaje que tuve que recorrer para destacar en este mundo. Quiero enseñarte lo alucinante que puede ser esto.</p>
  </section>
  <section class="homeposts">
    <h2>Aprende SEO On-Page</h2>
    <div class="homepostdisplayer">
      <div class="excerpt-post" id="post-2542">
        <a href="<?php echo $url; ?>articulo/sdfds/">
          <div class="posts-picture">
            <div class="masinfo-text"><span class="secondary"></span> Clic para + info</div>
          </div>
          <h3 id="name-2542" class="posts-h2">sdfds</h3>
          <div class="entry"><p>dsfdsdsf</p></div>
        </a>
      </div>
      <div class="excerpt-post" id="post-2501">
        <a href="<?php echo $url; ?>noticia/topic-authority/">
          <div class="posts-picture">
            <img src="<?php echo $url; ?>wp-content/uploads/cover-google-updates.jpg" alt="" width="350" height="200" loading="lazy" decoding="async">
            <div class="masinfo-text"><span class="secondary"></span> Clic para + info</div>
          </div>
          <h3 id="name-2501" class="posts-h2">Topic Authority</h3>
          <div class="entry">Como tiene en cuenta Google la autoridad de una web sobre cierto contenido</div>
        </a>
      </div>
      <div class="excerpt-post" id="post-2412">
        <a href="<?php echo $url; ?>articulo/sintaxis-de-urls/">
          <div class="posts-picture">
            <img src="<?php echo $url; ?>wp-content/uploads/cover-sintaxis-url.jpg" alt="" width="350" height="200" loading="lazy" decoding="async">
            <div class="masinfo-text"><span class="secondary"></span> Clic para + info</div>
          </div>
          <h3 id="name-2412" class="posts-h2">Sintaxis de URLs</h3>
          <div class="entry">La URL es la base del posicionamiento, puesto que los motores de búsqueda son un directorio/buscador de URLs</div>
        </a>
      </div>
      <div class="excerpt-post" id="post-2417">
        <a href="<?php echo $url; ?>articulo/data-uri/">
          <div class="posts-picture">
            <img src="<?php echo $url; ?>wp-content/uploads/cover-data-uri.jpg" alt="" width="350" height="200" loading="lazy" decoding="async">
            <div class="masinfo-text"><span class="secondary"></span> Clic para + info</div>
          </div>
          <h3 id="name-2417" class="posts-h2">Data URI</h3>
          <div class="entry">Un Data URI es un identificador único de distintos tipos de archivos que no requieren estar alojados en un servidor para ser cargados</div>
        </a>
      </div>
      <div class="excerpt-post" id="post-2326">
        <a href="<?php echo $url; ?>articulo/x-default/">
          <div class="posts-picture">
            <img src="<?php echo $url; ?>wp-content/uploads/cover-x-default.jpg" alt="" width="350" height="200" loading="lazy" decoding="async">
            <div class="masinfo-text"><span class="secondary"></span> Clic para + info</div>
          </div>
          <h3 id="name-2326" class="posts-h2">Valor x-default en el atributo hreflang</h3>
          <div class="entry">Mejorar la experiencia del usuario y motores de búsqueda en proyectos internacionales con el x-default</div>
        </a>
      </div>
      <div class="excerpt-post" id="post-2383">
        <a href="<?php echo $url; ?>noticia/googleother-user-agent/">
          <div class="posts-picture">
            <img src="<?php echo $url; ?>wp-content/uploads/cover-dejson-kayak.jpg" alt="" width="350" height="200" loading="lazy" decoding="async">
            <div class="masinfo-text"><span class="secondary"></span> Clic para + info</div>
          </div>
          <h3 id="name-2383" class="posts-h2">GOOGLEOTHER UN NUEVO USER AGENT</h3>
          <div class="entry">Un nuevo user-agent de Google con un misterioso propósito</div>
        </a>
      </div>
      <div class="excerpt-post" id="post-2344">
        <a href="<?php echo $url; ?>articulo/elementor-problemas/">
          <div class="posts-picture">
            <img src="<?php echo $url; ?>wp-content/uploads/cover-elementor.jpg" alt="" width="350" height="200" loading="lazy" decoding="async">
            <div class="masinfo-text"><span class="secondary"></span> Clic para + info</div>
          </div>
          <h3 id="name-2344" class="posts-h2">Elementor en SEO Técnico</h3>
          <div class="entry">Una pequeña parte de los problemas que suele dar Elementor en el SEO Técnico</div>
        </a>
      </div>
      <div class="excerpt-post" id="post-2334">
        <a href="<?php echo $url; ?>articulo/url-mayusculas-y-minusculas/">
          <div class="posts-picture">
            <img src="<?php echo $url; ?>wp-content/uploads/cover-upperlowercase.jpg" alt="" width="350" height="200" loading="lazy" decoding="async">
            <div class="masinfo-text"><span class="secondary"></span> Clic para + info</div>
          </div>
          <h3 id="name-2334" class="posts-h2">URL Mayúsculas y minúsculas</h3>
          <div class="entry">Gestionar las mayúsculas en una URL</div>
        </a>
      </div>
      <a href="<?php echo $url; ?>seo-avanzado/" class="ctaflot ctaofusqued cta">Ver más artículos</a>
    </div>
    <h2 class="subtitulo">Curiosidades en el mundo SEO</h2>
    <div class="homepostdisplayer">
      <div class="excerpt-post" id="post-1210">
        <a href="<?php echo $url; ?>curiosidades/tipos-de-imagenes/">
          <div class="posts-picture">
            <img src="<?php echo $url; ?>wp-content/uploads/cover-decorative-image.jpg" alt="" width="350" height="200" loading="lazy" decoding="async">
            <div class="masinfo-text"><span class="secondary"></span> Clic para + info</div>
          </div>
          <h3 id="name-1210" class="posts-h2">Tipos de imágenes en el SEO</h3>
          <div class="entry">Como identificar las imágenes dentro del SEO según su importancia</div>
        </a>
      </div>
      <div class="excerpt-post" id="post-758">
        <a href="<?php echo $url; ?>curiosidades/como-inserto-el-sitemap-dentro-del-robots-txt/">
          <div class="posts-picture">
            <img src="<?php echo $url; ?>wp-content/uploads/cover-cat-robots-sitemaps.jpg" alt="" width="350" height="200" loading="lazy" decoding="async">
            <div class="masinfo-text"><span class="secondary"></span> Clic para + info</div>
          </div>
          <h3 id="name-758" class="posts-h2">¿Cómo inserto el sitemap dentro del robots.txt?</h3>
          <div class="entry">Como enlazar el sitemap dentro del robots.txt</div>
        </a>
      </div>
      <div class="excerpt-post" id="post-2485">
        <a href="<?php echo $url; ?>curiosidades/desindexar-paginas-chino-japones/">
          <div class="posts-picture">
            <img src="<?php echo $url; ?>wp-content/uploads/cover-japa-ch.jpg" alt="" width="350" height="200" loading="lazy" decoding="async">
            <div class="masinfo-text"><span class="secondary"></span> Clic para + info</div>
          </div>
          <h3 id="name-2485" class="posts-h2">Solucionar hack páginas en chino o japonés</h3>
          <div class="entry">Solucionar la indexación de una web hackeada</div>
        </a>
      </div>
      <div class="excerpt-post" id="post-904">
        <a href="<?php echo $url; ?>curiosidades/critica-limit-login/">
          <div class="posts-picture">
            <img src="<?php echo $url; ?>wp-content/uploads/cover-limit-login.jpg" alt="" width="350" height="200" loading="lazy" decoding="async">
            <div class="masinfo-text"><span class="secondary"></span> Clic para + info</div>
          </div>
          <h3 id="name-904" class="posts-h2">Por qué no usar Limit Login Attempts</h3>
          <div class="entry">Limit login Attemps introduce registros falsos para que te asustes y compres la versión Premium.</div>
        </a>
      </div>
    </div>
    <a href="<?php echo $url; ?>seo-curiosidades/" class="ctaflot ctaofusqued cta">Ver más curiosidades</a>
  </section>
</main>
<footer id="main-footer" class="black-bg">
  <div class="container less-size">
    <section id="primaryfooter" class="row-elements">
      <div class="footer-column">
        <div class="title-footer"><img src="<?php echo $theme; ?>images/complements/tanit-footer.svg" alt="Carlos Sanchez Seo Manager" width="52" height="80" loading="lazy"></div>
        <div class="footer-text frase-footer">
          <p class="light-gray-color center">PRUEBA WPO<br>El Seo Técnico</p>
        </div>
      </div>
      <div class="footer-column">
        <div class="title-column titlesfooter">CATEGORÍAS</div>
        <div class="footer-text">
          <nav aria-label="Categorías">
            <ul class="footer-list">
              <li><a href="<?php echo $url; ?>seo-curiosidades/" title="curiosidades">curiosidades</a></li>
              <li><a href="<?php echo $url; ?>seo-avanzado/seo-avanzado/" title="Ver todos los posts de Blog de Seo Avanzado">Blog de Seo Avanzado</a></li>
              <li><a href="<?php echo $url; ?>seo-avanzado/enlazado/" title="Ver todos los posts de Enlazado">Enlazado</a></li>
              <li><a href="<?php echo $url; ?>seo-avanzado/seo-internacional/" title="Ver todos los posts de Internacional">Internacional</a></li>
              <li><a href="<?php echo $url; ?>seo-avanzado/metaetiquetas/" title="Ver todos los posts de Metaetiquetas">Metaetiquetas</a></li>
              <li><a href="<?php echo $url; ?>seo-avanzado/multimedia/" title="Ver todos los posts de Multimedia">Multimedia</a></li>
              <li><a href="<?php echo $url; ?>seo-avanzado/rastreo/" title="Ver todos los posts de Rastreo">Rastreo</a></li>
              <li><a href="<?php echo $url; ?>seo-avanzado/servidores/" title="Ver todos los posts de Servidores">Servidores</a></li>
              <li><a href="<?php echo $url; ?>seo-avanzado/tecnologias/" title="Ver todos los posts de Tecnologías">Tecnologías</a></li>
              <li><a href="<?php echo $url; ?>seo-avanzado/rendimiento-velocidad/" title="Ver todos los posts de WPO">WPO</a></li>
              <li><a href="<?php echo $url; ?>noticias/" title="noticias">Noticias</a></li>
            </ul>
          </nav>
        </div>
      </div>
      <div class="footer-column">
        <div class="title-column titlesfooter">ÚLTIMOS POSTS</div>
        <div class="footer-text">
          <nav aria-label="Últimos posts">
            <ul class="footer-list">
              <li><a href="<?php echo $url; ?>articulo/sdfds/">sdfds</a></li>
              <li><a href="<?php echo $url; ?>noticia/topic-authority/" title="Como tiene en cuenta Google la autoridad de una web sobre cierto contenido">Topic Authority</a></li>
              <li><a href="<?php echo $url; ?>curiosidades/desindexar-paginas-chino-japones/" title="Solucionar la indexación de una web hackeada">Solucionar hack páginas en chino o japonés</a></li>
              <li><a href="<?php echo $url; ?>articulo/sintaxis-de-urls/" title="La URL es la base del posicionamiento, puesto que los motores de búsqueda son un directorio/buscador de URLs">Sintaxis de URLs</a></li>
              <li><a href="<?php echo $url; ?>articulo/data-uri/" title="Un Data URI es un identificador único de distintos tipos de archivos que no requieren estar alojados en un servidor para ser cargados">Data URI</a></li>
              <li><a href="<?php echo $url; ?>articulo/x-default/" title="Mejorar la experiencia del usuario y motores de búsqueda en proyectos internacionales con el x-default">Valor x-default en el atributo hreflang</a></li>
              <li><a href="<?php echo $url; ?>noticia/googleother-user-agent/" title="Un nuevo user-agent de Google con un misterioso propósito">GOOGLEOTHER UN NUEVO USER AGENT</a></li>
              <li><a href="<?php echo $url; ?>articulo/elementor-problemas/" title="Una pequeña parte de los problemas que suele dar Elementor en el SEO Técnico">Elementor en SEO Técnico</a></li>
              <li><a href="<?php echo $url; ?>articulo/url-mayusculas-y-minusculas/" title="Gestionar las mayúsculas en una URL">URL Mayúsculas y minúsculas</a></li>
              <li><a href="<?php echo $url; ?>curiosidades/microsoft-clarity/">Microsoft Clarity</a></li>
            </ul>
          </nav>
        </div>
      </div>
      <div class="footer-column">
        <div class="title-footer">
          <div class="title-column titlesfooter">ACTUALÍZAME</div>
        </div>
        <div class="newsletter-monhly">Suscríbete para recibir <strong>un solo e-mail mensual</strong> con las noticias más importantes y destacadas del Seo.</div>
        <div class="email">
          <form id="sib_signup_form_2" method="post" class="sib_signup_form">
            <div class="sib_loader"><img src="<?php echo $url; ?>wp-includes/images/spinner.gif" alt="Cargando" width="20" height="20" loading="lazy"></div>
            <input type="hidden" name="sib_form_action" value="subscribe_form_submit">
            <input type="hidden" name="sib_form_id" value="2">
            <input type="hidden" name="sib_form_alert_notice" value="¡Por favor! Pon tu correo">
            <input type="hidden" name="sib_security" value="04fcdd2927">
            <div class="sib_signup_box_inside_2">
              <div class="sib_msg_disp"></div>
              <input type="email" class="sib-email-area" placeholder="Email" name="email" aria-label="Email" required>
              <div class="send-icon"><input type="submit" class="sib-default-btn" name="submit" value="➜" aria-label="Suscribirse"></div>
            </div>
          </form>
        </div>
      </div>
    </section>
  </div>
  <div class="rrss-footer">
    <a href="https://www.linkedin.com/in/carlos-sanchez-donate/" target="_blank" rel="nofollow noopener noreferrer" data-track="linkedin"><img class="rrss-picture" src="<?php echo $theme; ?>images/rrss/linkedin.svg" alt="Linkedin logo" width="50" height="50" loading="lazy"><div class="single-rrss">LinkedIn</div></a>
    <a href="https://youtu.be/ySK1GlufiTg" target="_blank" rel="nofollow noopener noreferrer"><img class="rrss-picture" src="<?php echo $theme; ?>images/rrss/yt.svg" alt="Logo Youtube" width="50" height="50" loading="lazy"><div class="single-rrss">Youtube</div></a>
    <a href="https://discord.gg/jgzsXYbwGd" target="_blank" rel="nofollow noopener noreferrer"><img class="rrss-picture" src="<?php echo $theme; ?>images/rrss/discord.svg" alt="Logo Discord" width="50" height="50" loading="lazy"><div class="single-rrss">Discord</div></a>
    <a href="https://www.tiktok.com/@elseotecnico" target="_blank" rel="nofollow noopener noreferrer"><img class="rrss-picture" src="<?php echo $theme; ?>images/rrss/tik-tok.svg" alt="Logo tiktok" width="50" height="50" loading="lazy"><div class="single-rrss">Tik Tok</div></a>
    <a href="https://www.instagram.com/elseotecnico/" target="_blank" rel="nofollow noopener noreferrer"><img class="rrss-picture" src="<?php echo $theme; ?>images/rrss/instagram.svg" alt="Logo Instagram" width="50" height="50" loading="lazy"><div class="single-rrss">Instagram</div></a>
    <a href="https://www.twitch.tv/carlos_sanchez_donate" target="_blank" rel="nofollow noopener noreferrer"><img class="rrss-picture" src="<?php echo $theme; ?>images/rrss/twitch.svg" alt="Twitch logo" width="50" height="50" loading="lazy"><div class="single-rrss">Twitch</div></a>
    <a href="https://twitter.com/SEO_Tecnico" target="_blank" rel="nofollow noopener noreferrer"><img class="rrss-picture" src="<?php echo $theme; ?>images/rrss/tw.svg" alt="Logo Twitter" width="50" height="50" loading="lazy"><div class="single-rrss">Twitter</div></a>
  </div>
</footer>
<section id="post-footer" class="dark-gray-bg">
  <div class="container">
    <div class="post-footer">
      <nav aria-label="Legal">
        <ul>
          <li><a href="<?php echo $url; ?>aviso-legal/" rel="nofollow">AVISO LEGAL</a></li>
          <li><a href="<?php echo $url; ?>politica-de-cookies/" rel="nofollow">POLÍTICA DE COOKIES</a></li>
          <li><a href="<?php echo $url; ?>politica-privacidad/" rel="nofollow">POLÍTICA DE PRIVACIDAD</a></li>
          <li><a href="<?php echo $url; ?>sitemap-index.xml">SITEMAP SEO</a></li>
          <li><a href="https://master.sanchezdonate.com/" target="_blank" rel="nofollow noopener">AULA VIRTUAL</a></li>
        </ul>
      </nav>
    </div>
  </div>
</section>
<script>!function(){"use strict";window.sibErrMsg={invalidMail:"Please fill out valid email address",requiredField:"Please fill out required fields",invalidDateFormat:"Please fill out valid date format",invalidSMSFormat:"Please fill out valid phone number"},window.ajax_sib_front_object={ajax_url:"https://carlos.sanchezdonate.com/wp-admin/admin-ajax.php",ajax_nonce:"04fcdd2927",flag_url:"https://carlos.sanchezdonate.com/wp-content/plugins/mailin/img/flags/"};var e=document.getElementById("countdowncarlos");if(e){var n,a=Number(e.dataset.fin),t=function(){var t=a-Date.now();if(t<0)return clearInterval(n),void(e.textContent="¡Ha comenzado la formación!");e.innerHTML="Comenzamos en: <time>"+Math.floor(t/864e5)+"d "+Math.floor(t%864e5/36e5)+"h "+Math.floor(t%36e5/6e4)+"m "+Math.floor(t%6e4/1e3)+"s</time>"};n=setInterval(t,1e3),t()}var i=document.getElementById("mobile-nab"),o=document.getElementById("menu-togle"),l=document.getElementById("close-menu");if(i&&o){var d=function(e){i.classList.toggle("expand-menu",e),o.setAttribute("aria-expanded",e?"true":"false")};o.addEventListener("click",function(){d(!i.classList.contains("expand-menu"))}),l&&l.addEventListener("click",function(){d(!1)})}var r=document.querySelector(".navbar-header");if(r){var c=!1,s=function(){var e=window.scrollY>=30;e!==c&&(c=e,r.classList.toggle("fixed-navbar",c))};window.addEventListener("scroll",s,{passive:!0}),s()}document.querySelectorAll('[data-track="linkedin"]').forEach(function(e){e.addEventListener("click",function(){"function"==typeof window.analyticsLinkedIn&&window.analyticsLinkedIn()})})}();</script>
</body>
</html>