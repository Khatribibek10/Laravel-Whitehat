// $(function(){
//     var overlay = $('<div id="overlay"></div>');
//     overlay.show();
//     overlay.appendTo(document.body);
//     $('.popup').show();
//     $('.close').click(function(){
//     $('.popup').hide();
//     overlay.appendTo(document.body).remove();
//     return false;
//     });
//     $('.x').click(function(){
//     $('.popup').hide();
//     overlay.appendTo(document.body).remove();
//     return false;
//     });
//     });

//     $(function() {
//         $$("#overlay").click(function() {
//           $(".popup").fadeTo(200, 1);
//         });
//         $(".close").click(function() {
//           $(".popup").fadeOut(200);
//         });
//       });

$(function(){
  var overlay = $('<div id="overlay"></div>');
  overlay.show();
  overlay.appendTo(document.body);
  $('.popup').show();
  });
