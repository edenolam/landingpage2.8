//SITE
$(function() {
    $(window).scroll(function() {
        //Header
        var scroll = $(window).scrollTop();
        if (scroll >= 300) {
            $("header").addClass('collapsed');
        } else {
            $("header").removeClass("collapsed");
        }

        //Loading des barres de skill
        $('.skill').each(function() {
          var visible = $(this).visible(true);
          var percent = $(this).find('.skill-bar .skill-active ').attr('data-perc');
          if ($(this).hasClass( "anim" )) {}
          else if (visible) {
            var randomval = Math.floor(Math.random() * (300 - 50 + 1)) + 50;
            $(this).addClass("anim");
            $(this).find('.skill-bar .skill-active ').animate({'width': percent+'%'}, 2000, 'swing', function(){
              $(this).find('.tooltipo').delay(randomval).animate({'top':'-28px','opacity':1}, 500);
            }).css('overflow', 'visible');
          }
        });

        //Test parallax

    });
});

$(document).ready(function() {
//  $(".carousel").carousel();
    //mapinitializeheader();
    $("#loader").removeClass("show").addClass("hidden");
});
$("form[name=contact]").submit(function(e) { //Controle du submit du formulaire de contact
    e.preventDefault();
    $.ajax({
      url:"/app_dev.php/authentifier",
      method:"GET",
      dataType:"json"
    }).done(function(json){
      if(json.statut == "success") //L'utilisateur peut envoyer son message
      {
        $("#ctrl").val(json.salt);
        $.ajax({
          url:"/app_dev.php/contact",
          method:"POST",
          data: {
              nomprenom:$("#cnom").val(),
              email:$("#cemail").val(),
              msg:$("#cmsg").val(),
              salt:$("#ctrl").val()
          },
          dataType:"json"
        }).done(function(json) {
            if(json.statut=="success") {
              $("#p-alert").text(""); 
              $("#p-alert").removeClass("show").addClass("hidden");
              $("#cnom").val(""); 
              $("#cemail").val(""); 
              $("#cmsg").val("");
              $("#formfields").removeClass("show").addClass("hidden");
              $("#formsuccess").removeClass("hidden").addClass("show");
            }

            else {
              var t = (json.data=="champs")? "Remplissez tous les champs":"Une erreur s'est produite lors de l'envoi du message";
              $("#p-alert").text(t);
              $("#p-alert").removeClass("hidden").addClass("show");
            }
        });
      }
      
      else {
        var t= (json.data=="time") ? "Vous ne pouvez pas envoyer de message actuellement, réessayez plus tard" : "Une erreur s'est produite lors de l'envoi du message";
        $("#p-alert").text(t);
        $("#p-alert").removeClass("hidden").addClass("show");
      }
    });
});

/** GOOGLE MAP
******************************************/
var map;
var local=false;
function initMap() {
  if(!local) {
    var latlng = new google.maps.LatLng(48.841859,2.266847);
    map = new google.maps.Map(document.getElementById("googlemaps"), {
      center : latlng,
      zoom:15,
      scrollwheel: false,
      scaleControl: false,
      disableDefaultUI: false,
      mapTypeId: google.maps.MapTypeId.ROADMAP
    });

    var image = "img/map-pin.png";
    var marker = new google.maps.Marker({
      map: map,
      icon: image,
      position: map.getCenter()
    });

    var contentString = "Groupe JurisMédia<br>134 avenue de Versailles<br>75016 Paris - France";
    var infowindow = new google.maps.InfoWindow({
      content: contentString
    });

    google.maps.event.addListener(marker, "click", function() {
      infowindow.open(map,marker);
    });
  }
}


//JQUERY .VISIBLE()
//https://github.com/customd/jquery-visible
(function($){

    /**
     * Copyright 2012, Digital Fusion
     * Licensed under the MIT license.
     * http://teamdf.com/jquery-plugins/license/
     *
     * @author Sam Sehnert
     * @desc A small plugin that checks whether elements are within
     *       the user visible viewport of a web browser.
     *       only accounts for vertical position, not horizontal.
     */
    var $w = $(window);
    $.fn.visible = function(partial,hidden,direction){

        if (this.length < 1)
            return;

        var $t        = this.length > 1 ? this.eq(0) : this,
            t         = $t.get(0),
            vpWidth   = $w.width(),
            vpHeight  = $w.height(),
            direction = (direction) ? direction : 'both',
            clientSize = hidden === true ? t.offsetWidth * t.offsetHeight : true;

        if (typeof t.getBoundingClientRect === 'function'){

            // Use this native browser method, if available.
            var rec = t.getBoundingClientRect(),
                tViz = rec.top    >= 0 && rec.top    <  vpHeight,
                bViz = rec.bottom >  0 && rec.bottom <= vpHeight,
                lViz = rec.left   >= 0 && rec.left   <  vpWidth,
                rViz = rec.right  >  0 && rec.right  <= vpWidth,
                vVisible   = partial ? tViz || bViz : tViz && bViz,
                hVisible   = partial ? lViz || rViz : lViz && rViz;

            if(direction === 'both')
                return clientSize && vVisible && hVisible;
            else if(direction === 'vertical')
                return clientSize && vVisible;
            else if(direction === 'horizontal')
                return clientSize && hVisible;
        } else {

            var viewTop         = $w.scrollTop(),
                viewBottom      = viewTop + vpHeight,
                viewLeft        = $w.scrollLeft(),
                viewRight       = viewLeft + vpWidth,
                offset          = $t.offset(),
                _top            = offset.top,
                _bottom         = _top + $t.height(),
                _left           = offset.left,
                _right          = _left + $t.width(),
                compareTop      = partial === true ? _bottom : _top,
                compareBottom   = partial === true ? _top : _bottom,
                compareLeft     = partial === true ? _right : _left,
                compareRight    = partial === true ? _left : _right;

            if(direction === 'both')
                return !!clientSize && ((compareBottom <= viewBottom) && (compareTop >= viewTop)) && ((compareRight <= viewRight) && (compareLeft >= viewLeft));
            else if(direction === 'vertical')
                return !!clientSize && ((compareBottom <= viewBottom) && (compareTop >= viewTop));
            else if(direction === 'horizontal')
                return !!clientSize && ((compareRight <= viewRight) && (compareLeft >= viewLeft));
        }
    };

})(jQuery);
