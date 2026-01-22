// alert(
//     "host = " +
//         $(location).attr("host") +
//         "\nhostname = " +
//         $(location).attr("hostname") +
//         "\npathname = " +
//         $(location).attr("pathname") +
//         "\nhref = " +
//         $(location).attr("href") +
//         "\nport = " +
//         $(location).attr("port") +
//         "\nprotocol = " +
//         $(location).attr("protocol")
// );

function obraLink() {
  $(".overlay").click(function (event) {
    window.location.href = $(this).data("link");
  });
}

$(document).ready(function () {
  //Switch the "Open" and "Close" state per click then slide up/down (depending on open/close state)
  var cont = 0;
  $(".flip").click(function () {
    if (cont > 0) {
      $(".select").slideUp("slow");
      cont = 0;
    } else {
      $(".select").slideDown("slow");
      cont++;
    }
    return false;
  });

  if (screen.width <= 768) {
    $(".toggle_container select").change(function () {
      $(".select").slideUp("slow");
    });
  }

  if (screen.width > 768) {
    var altura = $(".texto-1 div").height();
    $(".imagem-1").css("height", altura + "px");
  }

  $(".imagem-produto").click(function (event) {
    let id = $(this).data("id");
    $("#" + id).css("display", "block");
  });

  $(".lightbox").click(function (event) {
    $(this).css("display", "none");
  });

  $(".overlay").click(function (event) {
    window.location.href = $(this).data("link");
  });

  $(".seacrh-submit").click(function (event) {
    event.preventDefault();
    var data = {
      action: "ajax_searchObra",
      s: $(".header-pesquisa").val(),
      dataType: 'json',
    };

    $.post(ajax_auth_object.ajaxurl, data, function (response) {
      if (response.success) {
        window.location.href = "./acervo/";
        obraLink();
      } else {
        $(".sem-resultado").fadeIn();
      }
    });
  });

  $(".close-modal").click(function (event) {
    $("#id04").css("display", "none");
  });

  $(".limpa-pesquisa-autor").on("click", function () {
    var data = {
      action: "ajaxAutor",
    };

    $.post(ajax_auth_object.ajaxurl, data, function (response) {
      if (response.success) {
        //console.log(response.data);
        $(".autor-pesquisa").prop("selectedIndex", 0);
        $(".galeria-autor").html(response.data).fadeIn();
        obraLink();
      }
    });
    return false;
  });

  $(".limpa-pesquisa").on("click", function () {
    if (!$(".carrega-acervo-pesquisa").hasClass("carrega-obra")) {
      $(".carrega-acervo-pesquisa").addClass("carrega-obra");
      $(".carrega-obra").removeClass("carrega-acervo-pesquisa");
    }
    var data = {
      action: "ajax_acervoObra",
      terms: "todos",
    };

    $.post(ajax_auth_object.ajaxurl, data, function (response) {
      if (response.success) {
        $(".acervo-pesquisa").prop("selectedIndex", 0);
        $(".galeria-acervo").html(response.data).fadeIn();

        if (response.cont <= 12) {
          $(".carrega-obra").fadeOut();
        } else {
          $(".carrega-obra").fadeIn();
        }
        obraLink();
      }
    });

    return false;
  });

  function carregaAcervo() {
    $(".carrega-acervo-pesquisa").on("click", function () {
      var values = [];
      $(".acervo-pesquisa").each(function () {
        if ($(this).find("option:selected").val() != "") {
          values.push({
            taxonomy: $(this).data("name"),
            terms: $(this).find("option:selected").val(),
          });
        }
      });
      var data = {
        action: "ajax_acervoObra",
        campos: values,
      };

      $.post(ajax_auth_object.ajaxurl, data, function (response) {
        if (response.success) {
          //$(".acervo-pesquisa").prop("selectedIndex", 0);
          $(".galeria-acervo").append(response.data).fadeIn();
          $(".carrega-acervo-pesquisa").fadeIn();
          if (response.cont <= 12) {
            $(".carrega-acervo-pesquisa").fadeOut();
          }
          obraLink();
        }
      });
    });
  }

  $(".acervo-pesquisa").on("change", function () {
    var values = [];
    $(".carrega-obra").unbind("click");
    if (!$(".carrega-obra").hasClass("carrega-acervo-pesquisa")) {
      $(".carrega-obra").addClass("carrega-acervo-pesquisa");
      $(".carrega-acervo-pesquisa").removeClass("carrega-obra");
    }
    $(".acervo-pesquisa").each(function () {
      if ($(this).find("option:selected").val() != "") {
        values.push({
          taxonomy: $(this).data("name"),
          terms: $(this).find("option:selected").val(),
        });
      }
    });
    var data = {
      action: "ajax_acervoObra",
      campos: values,
    };

    $.post(ajax_auth_object.ajaxurl, data, function (response) {
      if (response.success) {
        //$(".acervo-pesquisa").prop("selectedIndex", 0);
        $(".galeria-acervo").html(response.data).fadeIn();
        $(".carrega-acervo-pesquisa").fadeIn();
        if (response.cont <= 12) {
          $(".carrega-acervo-pesquisa").fadeOut();
        }

        obraLink();
        carregaAcervo();
      } else {
        $(".carrega-obra").css("display", "none");
        $(".galeria-acervo")
          .html(
            "<div class='sem-resultado col-lg-12 pb-5' data-aos='fade-right' data-aos-delay='100'>Não há resultados para essa pesquisa!</div>"
          )
          .fadeIn();
      }
    });
  });

  $(".autor-pesquisa").on("change", function () {
    var values = [];
    $(".autor-pesquisa").each(function () {
      if ($(this).find("option:selected").val() != "") {
        values.push({
          taxonomy: $(this).data("name"),
          terms: $(this).find("option:selected").val(),
        });
      }
    });

    var data = {
      action: "ajax_autorAcervoObra",
      campos: values,
    };

    $.post(ajax_auth_object.ajaxurl, data, function (response) {
      if (response.success) {
        //console.log(response.data);
        $(".galeria-autor").html(response.data).fadeIn();
        obraLink();
      } else {
        $(".galeria-autor")
          .html(
            "<div class='sem-resultado col-lg-12 pb-5' data-aos='fade-right' data-aos-delay='100'>Não há resultados para essa pesquisa!</div>"
          )
          .fadeIn();
      }
    });
  });

  $(".limpa-pesquisa-autor-produto").on("click", function () {
    var data = {
      action: "ajax_autorObra",
      id_autor: $("#id_autor").val(),
    };
    $.post(ajax_auth_object.ajaxurl, data, function (response) {
      if (response.success) {
        $(".autor-produto-pesquisa").prop("selectedIndex", 0);
        $(".galeria-autor").html(response.data).fadeIn();
      }
    });
    return false;
  });

  $(".autor-produto-pesquisa").on("change", function () {
    var values = [];
    $(".autor-produto-pesquisa").each(function () {
      if ($(this).find("option:selected").val() != "") {
        values.push({
          taxonomy: $(this).data("name"),
          terms: $(this).find("option:selected").val(),
        });
      }
    });
    var data = {
      action: "ajax_autorObra",
      campos: values,
      id_autor: $("#id_autor").val(),
      dataType: 'json',
    };
    $.post(ajax_auth_object.ajaxurl, data, function (response) {
      if (response.success) {
        //console.log(response.data);
        $(".galeria-autor").html(response.data).fadeIn();

        obraLink();
      } else {
        $(".galeria-autor")
          .html(
            "<div class='sem-resultado col-lg-12 pb-5' data-aos='fade-right' data-aos-delay='100'>Não há resultados para essa pesquisa!</div>"
          )
          .fadeIn();
      }
    });
  });

  let mini_cart_item = $(".cd-cart-items li").length;
  $(".qty").text(mini_cart_item);

  $(".single-item").slick({
    dots: true,
    speed: 1000,
    slidesToShow: 1,
    autoplay: true,
    arrows: false,
  });
  // instantiate the accordion
  $("#example1").accordionSlider({
    width: 1920,
    height: 400,
    visiblePanels: 5,
    closePanelsOnMouseOut: false,
    autoplay: false,
    breakpoints: {
      960: { visiblePanels: 5 },

      800: {
        visiblePanels: 1,
        width: "100%",
      },
    },
  });

  $("#example1Mobile").accordionSlider({
    width: 1920,
    height: 400,
    visiblePanels: 5,
    closePanelsOnMouseOut: false,
    autoplay: false,
    breakpoints: {
      960: { visiblePanels: 5 },

      800: {
        visiblePanels: 3,
        orientation: "horizontal",
        width: 600,
        height: 500,
      },

      650: { visiblePanels: 1, width: "100%" },
    },
  });

  $("#galeriaSlider").accordionSlider({
    width: 1920,
    height: 600,
    visiblePanels: 5,
    closePanelsOnMouseOut: false,
    autoplay: false,
    breakpoints: {
      960: { visiblePanels: 5 },

      800: {
        visiblePanels: 1,
        width: "100%",
      },
    },
  });

  $("#slider-sobre").accordionSlider({
    width: 1920,
    height: 400,
    closePanelsOnMouseOut: false,
    autoplay: false,
    breakpoints: {
      960: { visiblePanels: 5 },

      800: {
        visiblePanels: 1,
        width: "100%",
      },
    },
  });

  $(".obra-destaque").slick({
    dots: false,
    infinite: false,
    speed: 300,
    slidesToShow: 1,
    centerMode: false,
    variableWidth: true,
    arrows: true,
    responsive: [
      {
        breakpoint: 1024,
        settings: {
          slidesToShow: 3,
          slidesToScroll: 3,
          variableWidth: false,
        },
      },
      {
        breakpoint: 600,
        settings: {
          slidesToShow: 1,
          slidesToScroll: 1,
          variableWidth: false,
        },
      },
      {
        breakpoint: 480,
        settings: {
          slidesToShow: 1,
          slidesToScroll: 1,
          variableWidth: false,
        },
      },
    ],
  });

  $(".estilo").slick({
    dots: false,
    infinite: true,
    speed: 300,
    slidesToShow: 1,
    centerMode: false,
    variableWidth: true,
    arrows: true,
    responsive: [
      {
        breakpoint: 1024,
        settings: {
          slidesToShow: 3,
          slidesToScroll: 3,
          variableWidth: false,
        },
      },
      {
        breakpoint: 600,
        settings: {
          slidesToShow: 1,
          slidesToScroll: 1,
          variableWidth: false,
        },
      },
      {
        breakpoint: 480,
        settings: {
          slidesToShow: 1,
          slidesToScroll: 1,
          variableWidth: false,
        },
      },
    ],
  });

  $(".acervo").slick({
    dots: false,
    infinite: true,
    speed: 300,
    slidesToShow: 1,
    centerMode: false,
    variableWidth: true,
    arrows: true,
    responsive: [
      {
        breakpoint: 1024,
        settings: {
          slidesToShow: 6,
          slidesToScroll: 3,
          variableWidth: false,
        },
      },
      {
        breakpoint: 600,
        settings: {
          slidesToShow: 1,
          slidesToScroll: 1,
          variableWidth: false,
        },
      },
      {
        breakpoint: 480,
        settings: {
          slidesToShow: 1,
          slidesToScroll: 1,
          variableWidth: false,
        },
      },
    ],
  });

  $(".destaque").slick({
    dots: false,
    infinite: false,
    speed: 300,
    slidesToShow: 1,
    centerMode: false,
    variableWidth: true,
    arrows: true,
    responsive: [
      {
        breakpoint: 1024,
        settings: {
          slidesToShow: 6,
          slidesToScroll: 3,
          variableWidth: false,
        },
      },
      {
        breakpoint: 600,
        settings: {
          slidesToShow: 1,
          slidesToScroll: 1,
          variableWidth: false,
        },
      },
      {
        breakpoint: 480,
        settings: {
          slidesToShow: 1,
          slidesToScroll: 1,
          variableWidth: false,
        },
      },
    ],
  });

  // change the responsive mode
  $(".controls a").click(function (event) {
    event.preventDefault();

    if ($(this).hasClass("auto")) {
      // change the responsive mode to 'auto' and remove the 'custom-responsive' class
      $("#example1").removeClass("custom-responsive");
      $("#example1").accordionSlider("responsiveMode", "auto");

      // change the arrows' visibility
      $(".auto-arrow").show();
      $(".custom-arrow").hide();
    } else if ($(this).hasClass("custom")) {
      // change the responsive mode to 'custom' and add the 'custom-responsive'
      // class in order to use it as a reference in the CSS code
      $("#example1").addClass("custom-responsive");
      $("#example1").accordionSlider("responsiveMode", "custom");

      // change the arrows' visibility
      $(".custom-arrow").show();
      $(".auto-arrow").hide();
    }
  });

  //Carrega obra
  $(".carrega-obra").on("click", function () {
    var data = {
      action: "ajax_carregaAcervo",
    };

    $.post(ajax_auth_object.ajaxurl, data, function (response) {
      if (response.success) {
        $(".galeria-acervo").append(response.data).fadeIn();
        if (response.count == 1) {
          $(".carrega-obra").fadeOut();
        }
        obraLink();
      }
    });

    return false;
  });

  //Senha
  var senha = $("#senha");
  var olhoFechado = $(".olho-fechado");
  var olhoAberto = $(".olho-aberto");

  olhoFechado.click(function () {
    senha.attr("type", "text");
    olhoFechado.css("display", "none");
    olhoAberto.css("display", "block");
  });

  olhoAberto.click(function () {
    senha.attr("type", "password");
    olhoFechado.css("display", "block");
    olhoAberto.css("display", "none");
  });

  //Confirmar senha
  var confirmarSenha = $("#confirmar-senha");
  var confirmarSenhaolhoFechado = $(".confirmarSenhaolho-fechado");
  var confirmarSenhaolhoAberto = $(".confirmarSenhaolho-aberto");

  confirmarSenhaolhoFechado.click(function () {
    confirmarSenha.attr("type", "text");
    confirmarSenhaolhoFechado.css("display", "none");
    confirmarSenhaolhoAberto.css("display", "block");
  });

  confirmarSenhaolhoAberto.click(function () {
    confirmarSenha.attr("type", "password");
    confirmarSenhaolhoFechado.css("display", "block");
    confirmarSenhaolhoAberto.css("display", "none");
  });

  // para evitar o problema de arrastar a imagem e a senha continuar exposta,
  //citada pelo nosso amigo nos comentários
  let liberar;
  $(confirmarSenha).keyup(function () {
    if (confirmarSenha.val() != senha.val()) {
      confirmarSenha.css("border", "1px solid red");
      $(".conferir").css("border", "1px solid red");
      $(".senha-nao-confere").css("display", "block");
      confirmarSenha.css("border-right", "none");
      $(".conferir").css("border-left", "none");
      liberar = false;
      $(".cadastrar").attr("disabled", true);
      $(".cadastrar").addClass("disabled");
    } else {
      $(".senha-nao-confere").css("display", "none");
      confirmarSenha.css("border", "1px solid");
      confirmarSenha.css("border-right", "none");
      $(".conferir").css("border", "1px solid");
      $(".conferir").css("border-left", "none");
      liberar = true;

      if ($(".check-termo-uso").is(":checked")) {
        $(".cadastrar").attr("disabled", false);
        $(".cadastrar").removeClass("disabled");
      }
    }
  });

  $(".check-termo-uso").on("click", function () {
    if ($(".check-termo-uso").is(":checked") && liberar) {
      $(".cadastrar").attr("disabled", false);
      $(".cadastrar").removeClass("disabled");
    } else {
      $(".cadastrar").attr("disabled", true);
      $(".cadastrar").addClass("disabled");
    }
  });

  //Submit Cadastro
  $(".cadastrar").click(function (e) {
    e.preventDefault();
  });

  //Toogle search bar
  $(".search-obra").click(function () {
    $("#header .pesquisa").slideToggle("500", "easeInOutCirc");
    $("#header .pesquisa input").focus();
  });

  var cart_trigger = $(".cd-cart-trigger");
  var lateral_cart = $("#cd-cart");
  var shadow_layer = $("#cd-shadow-layer");

  //open cart
  cart_trigger.on("click", function (event) {
    event.preventDefault();
    if (lateral_cart.hasClass("speed-in")) {
      lateral_cart.removeClass("speed-in");
      shadow_layer.removeClass("is-visible");
      $("body").removeClass("overflow-hidden");
    } else {
      shadow_layer.addClass("is-visible");
      //close lateral menu (if it's open)
      lateral_cart.addClass("speed-in");
      $("body").addClass("overflow-hidden");
    }
  });

  //close lateral cart or lateral menu
  shadow_layer.on("click", function () {
    shadow_layer.removeClass("is-visible");
    lateral_cart.removeClass("speed-in");
    $("body").removeClass("overflow-hidden");
  });

  ///zoom image gallery

  //$(".show").zoomImage();

  $("input").attr("autocomplete", "off");

  if ($(".woocommerce form .form-row label").hasClass("screen-reader-text")) {
    $(".woocommerce form .form-row label").removeClass("screen-reader-text");
  }
});

$(document).on("click", ".cd-item-remove", function (e) {
  e.preventDefault();

  var product_id = $(this).attr("data-product_id"),
    cart_item_key = $(this).attr("data-cart_item_key"),
    product_container = $(this).parents(".mini_cart_item");

  $.ajax({
    type: "POST",
    dataType: "json",
    url: wc_add_to_cart_params.ajax_url,
    data: {
      action: "product_remove",
      product_id: product_id,
      cart_item_key: cart_item_key,
    },
    success: function (response) {
      let id = $(".box-compra .btn-black").attr("data-product_id");

      if (product_id == id) {
        $(".box-compra .produto-inserido-cart").css("display", "none");
      }

      $(".box-compra .btn-black.buttom-add-" + product_id + "").fadeIn();

      $(".product-" + product_id)
        .remove()
        .fadeOut();

      let cart_item = $(".cd-cart-items li").length;
      $(".qty").text(cart_item);
      if (cart_item == 0) {
        $(".checkout-btn").css("display", "none");
        $(".cart-empty").fadeIn(2000);
      }
    },
  });
});
