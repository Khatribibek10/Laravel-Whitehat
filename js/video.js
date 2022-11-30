var iframe = document.querySelector('iframe');
var player = new Vimeo.Player(iframe);
function foo() {
    
    player.getCurrentTime().then(function(time) {
        console.log('time:', time);
        if(time >= 360){  
            player.pause()
        }
    });
    setTimeout(foo, 1000);
}
player.on('play', function() {
    foo();
});