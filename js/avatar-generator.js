const skins = ["ffdbb4","edb98a","fd9841","fcee93","d08b5b","ae5d29","614335"];
const eyes = ["default","dizzy","eyeroll","happy","close","hearts","side","wink","squint","surprised","winkwacky","cry"];
const eyebrows = ["default","default2","raised","sad","sad2","unibrow","updown","updown2","angry","angry2"];
const mouths = ["default","twinkle","tongue","smile","serious","scream","sad","grimace","eating","disbelief","concerned","vomit"];
const hairstyles = ["bold","longhair","longhairbob","hairbun","longhaircurly","longhaircurvy","longhairdread","nottoolong","miawallace","longhairstraight","longhairstraight2","shorthairdreads","shorthairdreads2","shorthairfrizzle","shorthairshaggy","shorthaircurly","shorthairflat","shorthairround","shorthairwaved","shorthairsides"];
const haircolors = ["bb7748_9a4f2b_6f2912","404040_262626_101010","c79d63_ab733e_844713","e1c68e_d0a964_b88339","906253_663d32_3b1d16","f8afaf_f48a8a_ed5e5e","f1e6cf_e9d8b6_dec393","d75324_c13215_a31608","59a0ff_3777ff_194bff"];
const facialhairs = ["none","magnum","fancy","magestic","light"];
const clothes = ["vneck","sweater","hoodie","overall","blazer"];
const fabriccolors = ["545454","65c9ff","5199e4","25557c","e6e6e6","929598","a7ffc4","ffdeb5","ffafb9","ffffb1","ff5c5c","e3adff"];
const backgroundcolors = ["ffffff","f5f6eb","e5fde2","d5effd","d1d0fc","f7d0fc","d0d0d0"];
const glasses = ["none","rambo","fancy","old","nerd","fancy2","harry"];
const glassopacities = ["10","25","50","75","100"];
const tattoos = ["non","harry","airbender","krilin","front","tribal","tribal2","throat"];
const accesories = ["none","earphones","earring1","earring2","earring3"];

let current_skincolor = "edb98a";
let current_hairstyle = "longhair";
let current_haircolor = "bb7748_9a4f2b_6f2912";
let current_fabriccolors = "545454";
let current_backgroundcolors = "ffffff";
let current_glassopacity = 0.5;

const BASE = "flex-none w-[53px] h-[53px] m-[5px] border border-[#707070] cursor-pointer rounded-[10px]";
const SPRITE = `${BASE} bg-[url(https://i.imgur.com/q0DdlUI.png)]`;
const OPACITY_ITEM = "flex-none w-[53px] h-[43px] m-[5px] border border-[#707070] cursor-pointer rounded-[10px] text-center text-[21px] font-bold pt-[10px] text-[#707070]";

function pick(arr) {
  return arr[Math.floor(Math.random() * arr.length)];
}

function spriteDiv(cssClass, idPrefix, item, bgColor, yOffset, index) {
  return `<div class='${cssClass} ${SPRITE}' id='${idPrefix}${item}' style='background-color:#${bgColor};background-position:${index * -53}px ${yOffset}px;'></div>`;
}

function solidDiv(cssClass, idPrefix, item, bgColor) {
  return `<div class='${cssClass} ${BASE}' id='${idPrefix}${item}' style='background-color:#${bgColor};'></div>`;
}

$(document).ready(function() {
  const body = $('body');

  body.delegate("#menu_list button", "click", function() {
    const idx = $(this).attr("id");
    $("#options_title").html("SELECT " + $(this).html());

    let html = "";
    switch (idx) {
      case "skincolor":
        html = skins.map(s => solidDiv("skins", "s_", s, s)).join("");
        break;
      case "eyes":
        html = eyes.map((e, i) => spriteDiv("eyes", "e_", e, current_skincolor, 0, i)).join("");
        break;
      case "eyebrows":
        html = eyebrows.map((e, i) => spriteDiv("eyebrows", "eb_", e, current_skincolor, -53, i)).join("");
        break;
      case "mouths":
        html = mouths.map((m, i) => spriteDiv("mouths", "m_", m, current_skincolor, -106, i)).join("");
        break;
      case "hairstyles":
        html = hairstyles.map((h, i) => spriteDiv("hairstyles", "h_", h, "ffffff", -159, i)).join("");
        break;
      case "haircolors":
        html = haircolors.map(hc => solidDiv("haircolors", "hc_", hc, hc.split("_")[0])).join("");
        break;
      case "facialhairs":
        html = facialhairs.map((f, i) => spriteDiv("facialhairs", "f_", f, "ffffff", -212, i)).join("");
        break;
      case "clothes":
        html = clothes.map((c, i) => spriteDiv("clothes", "c_", c, "ffffff", -265, i)).join("");
        break;
      case "fabriccolors":
        html = fabriccolors.map(f => solidDiv("fabriccolors", "f_", f, f)).join("");
        break;
      case "backgroundcolors":
        html = backgroundcolors.map(b => solidDiv("backgroundcolors", "g_", b, b)).join("");
        break;
      case "glasses":
        html = glasses.map((g, i) => spriteDiv("glasses", "g_", g, "ffffff", -313, i)).join("");
        break;
      case "glassopacity":
        html = glassopacities.map(o =>
          `<div class='glassopacity ${OPACITY_ITEM}' id='o_${o}' style='background-color:#ffffff;'>${o}%</div>`
        ).join("");
        break;
      case "tattoos":
        html = tattoos.map((t, i) => spriteDiv("tattoos", "t_", t, "ffffff", -419, i)).join("");
        break;
      case "accesories":
        html = accesories.map((a, i) => spriteDiv("accesories", "a_", a, "ffffff", -369, i)).join("");
        break;
    }

    $("#options_div").html(html);
    $("#menu_lines").click();
  });

  body.delegate("#random", "click", random);

  body.delegate("#menu_lines", "click", function() {
    const $menu = $("#menu");
    const isActive = $menu.hasClass("active");

    if (!isActive) {
      $menu.addClass("active").css("border", "0px");
      $menu.stop().animate({ width: "360px" }, {
        duration: 300,
        complete() {
          $(this).stop().animate({ height: "460px" }, { duration: 300 });
        }
      });
    } else {
      $menu.removeClass("active").css("border-right", "1px solid #707070");
      $menu.stop().animate({ height: "99px" }, {
        duration: 300,
        complete() {
          $(this).stop().animate({ width: "60px" }, { duration: 300 });
        }
      });
    }
  });

  body.delegate(".skins", "click", function() {
    const id = $(this).attr("id").substr(2);
    current_skincolor = id;
    $("#skin #body").attr("fill", "#" + id);
  });

  body.delegate(".eyes", "click", function() {
    const id = $(this).attr("id").substr(2);
    $("#eyes g").hide();
    $("#eyes #e_" + id).show();
  });

  body.delegate(".eyebrows", "click", function() {
    const id = $(this).attr("id").substr(3);
    $("#eyebrows g").hide();
    $("#eyebrows #eb_" + id).show();
  });

  body.delegate(".mouths", "click", function() {
    const id = $(this).attr("id").substr(2);
    $("#mouths g").hide();
    $("#mouths #m_" + id).show();
  });

  body.delegate(".hairstyles", "click", function() {
    const id = $(this).attr("id").substr(2);
    current_hairstyle = id;
    $("#hair_front g, #hair_back g").hide();
    $("#hair_front .h_" + id + ", #hair_back .h_" + id).show();
    const color = current_haircolor.split("_");
    $("#hair_front .h_" + id + " .tinted").attr("fill", "#" + color[0]);
    $("#hair_back .h_" + id + " .tinted").attr("fill", "#" + color[1]);
    $("#facialhair g .tinted").attr("fill", "#" + color[2]);
  });

  body.delegate(".haircolors", "click", function() {
    const id = $(this).attr("id").substr(3);
    current_haircolor = id;
    const color = id.split("_");
    $("#hair_front .h_" + current_hairstyle + " .tinted").attr("fill", "#" + color[0]);
    $("#hair_back .h_" + current_hairstyle + " .tinted").attr("fill", "#" + color[1]);
    $("#facialhair g .tinted").attr("fill", "#" + color[2]);
  });

  body.delegate(".facialhairs", "click", function() {
    const id = $(this).attr("id").substr(2);
    $("#facialhair g").hide();
    $("#facialhair #f_" + id).show();
  });

  body.delegate(".clothes", "click", function() {
    const id = $(this).attr("id").substr(2);
    $("#clothes g").hide();
    $("#clothes #c_" + id).show();
  });

  body.delegate(".fabriccolors", "click", function() {
    const id = $(this).attr("id").substr(2);
    current_fabriccolors = id;
    $("#clothes g .tinted").attr("fill", "#" + id);
  });

  body.delegate(".backgroundcolors", "click", function() {
    const id = $(this).attr("id").substr(2);
    current_backgroundcolors = id;
    $("#background").attr("fill", "#" + id);
  });

  body.delegate(".glasses", "click", function() {
    const id = $(this).attr("id").substr(2);
    $("#glasses g").hide();
    $("#glasses #g_" + id).show();
  });

  body.delegate(".glassopacity", "click", function() {
    current_glassopacity = parseInt($(this).attr("id").substr(2)) / 100;
    $(".glass").attr("fill-opacity", current_glassopacity);
  });

  body.delegate(".tattoos", "click", function() {
    const id = $(this).attr("id").substr(2);
    $("#tattoos g").hide();
    $("#tattoos #t_" + id).show();
  });

  body.delegate(".accesories", "click", function() {
    const id = $(this).attr("id").substr(2);
    $("#accesories g").hide();
    $("#accesories #a_" + id).show();
  });

  random();
});

function random() {
  const rand_skins       = pick(skins);
  const rand_eyes        = pick(eyes);
  const rand_eyebrows    = pick(eyebrows);
  const rand_mouths      = pick(mouths);
  const rand_hairstyles  = pick(hairstyles);
  const rand_haircolors  = pick(haircolors);
  const rand_facialhairs = pick(facialhairs);
  const rand_clothes     = pick(clothes);
  const rand_fabriccolors     = pick(fabriccolors);
  const rand_backgroundcolors = pick(backgroundcolors);
  const rand_glasses          = pick(glasses);
  const rand_glassopacities   = parseInt(pick(glassopacities)) / 100;
  const rand_tattoos    = pick(tattoos);
  const rand_accesories = pick(accesories);

  current_skincolor        = rand_skins;
  current_hairstyle        = rand_hairstyles;
  current_haircolor        = rand_haircolors;
  current_fabriccolors     = rand_fabriccolors;
  current_backgroundcolors = rand_backgroundcolors;
  current_glassopacity     = rand_glassopacities;

  const color = rand_haircolors.split("_");

  $("#skin #body").attr("fill", "#" + rand_skins);
  $("#eyes g").hide();
  $("#eyes #e_" + rand_eyes).show();
  $("#eyebrows g").hide();
  $("#eyebrows #eb_" + rand_eyebrows).show();
  $("#mouths g").hide();
  $("#mouths #m_" + rand_mouths).show();
  $("#hair_front g, #hair_back g").hide();
  $("#hair_front .h_" + rand_hairstyles).show();
  $("#hair_back .h_" + rand_hairstyles).show();
  $("#hair_front .h_" + rand_hairstyles + " .tinted").attr("fill", "#" + color[0]);
  $("#hair_back .h_" + rand_hairstyles + " .tinted").attr("fill", "#" + color[1]);
  $("#facialhair g").hide();
  $("#facialhair #f_" + rand_facialhairs).show();
  $("#facialhair g .tinted").attr("fill", "#" + color[2]);
  $("#clothes g").hide();
  $("#clothes #c_" + rand_clothes).show();
  $("#clothes g .tinted").attr("fill", "#" + rand_fabriccolors);
  $("#glasses g").hide();
  $("#glasses #g_" + rand_glasses).show();
  $(".glass").attr("fill-opacity", rand_glassopacities);
  $("#background").attr("fill", "#" + rand_backgroundcolors);
  $("#tattoos g").hide();
  $("#tattoos #t_" + rand_tattoos).show();
  $("#accesories g").hide();
  $("#accesories #a_" + rand_accesories).show();
}

// Download / save avatar
$('#download').click(function() {
  function blobToDataURL(blob, callback) {
    const reader = new FileReader();
    reader.onload = e => callback(e.target.result);
    reader.readAsDataURL(blob);
  }

  async function setIcon(url) {
    try {
      const response = await fetch('/setIcon', {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ url }),
        credentials: 'same-origin'
      });

      if (!response.ok) {
        const { message } = await response.json();
        console.error('Avatar update failed:', message);
        alert('Failed to update avatar: ' + message);
        return false;
      }

      console.log('Avatar updated successfully');
      return true;
    } catch (error) {
      console.error('Error during avatar update:', error);
      alert('Error updating avatar');
      return false;
    }
  }

  const svg = document.querySelector('#avatar svg');
  const data = (new XMLSerializer()).serializeToString(svg);
  const canvas = document.createElement('canvas');

  canvg(canvas, data, {
    renderCallback() {
      canvas.toBlob(blob => {
        blobToDataURL(blob, dataurl => {
          setIcon(dataurl).catch(console.error);
        });
      });
    }
  });
});
