$('.dropdown-menu a.dropdown-toggle').on('click', function(e) {
  
  var $MenuPadre = $(this).parents('.dropdown-menu').first();
  
  var $subMenu = $(this).next(".dropdown-menu");
  if($MenuPadre.offset().left + $MenuPadre.width() + $subMenu.width()<$(window).width()){
    $subMenu.removeClass('dropdown-submenu-rigth');
    if(!$subMenu.hasClass('dropdown-submenu-left')){
      $subMenu.addClass('dropdown-submenu-left');
    }
  }else{
    $subMenu.removeClass('dropdown-submenu-left');
    if(!$subMenu.hasClass('dropdown-submenu-rigth')){
      $subMenu.addClass('dropdown-submenu-rigth');
    }
  }

  $subMenu.toggle( "slow" );

  return false;
});
$('.dropdown').on('show.bs.dropdown',function() {
  $(this).find('.dropdown-menu').first().stop(true, true).slideToggle(1000);
});

$('.dropdown').on('hide.bs.dropdown',function() {
  $(this).find('.dropdown-menu').first().stop(true, true).slideToggle(1000);
});