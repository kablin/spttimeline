<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <link rel="icon" href="/favicon.ico" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title></title>
  <link rel="stylesheet" type="text/css" href="/loader.css" />
  @vite(['resources/js/main.js'])
</head>

 @if (  env("CONSOLE_OFF", false)  )
  <body  oncontextmenu="return false;">
 @else
  <body >
 @endif

  <div id="app">
    
    <div id="loading-bg">
      <div class="loading-logo">
        <img src="/images/logosmall.svg" alt="Logo" />
      </div>
      <div class="loading">
        <div class="effect-1 effects"></div>
        <div class="effect-2 effects"></div>
        <div class="effect-3 effects"></div>
      </div>
    </div>
  </div>
  
  <script>
    const loaderColor = localStorage.getItem( '#000000')
    const primaryColor = localStorage.getItem('Vuexy-initial-loader-color') || '#7367F0'

    if (loaderColor)
      document.documentElement.style.setProperty('--initial-loader-bg', loaderColor)
    if (primaryColor)
      document.documentElement.style.setProperty('--initial-loader-color', primaryColor)

      @if  ( env("CONSOLE_OFF", false)  )
      document.onkeydown = function(e) {
      if(event.keyCode == 123) {
      return false;
      }
      if(e.ctrlKey && e.shiftKey && e.keyCode == 'I'.charCodeAt(0)){
      return false;
      }
      if(e.ctrlKey && e.shiftKey && e.keyCode == 'J'.charCodeAt(0)){
      return false;
      }
      if(e.ctrlKey && e.keyCode == 'U'.charCodeAt(0)){
      return false;
      }
      }
      @endif

    // (function(){(function c(d,w,m,i) {
    //     window.supportAPIMethod = m;
    //     var s = d.createElement('script');
    //     s.id = 'supportScript';
    //     var id = '79c9b113a0174fdbd3a936f026b1057c';
    //     s.src = (!i ? 'https://lcab.talk-me.ru/support/support.js' : 'https://static.site-chat.me/support/support.int.js') + '?h=' + id;
    //     s.onerror = i ? undefined : function(){c(d,w,m,true)};
    //     w[m] = w[m] ? w[m] : function(){(w[m].q = w[m].q ? w[m].q : []).push(arguments);};
    //     (d.head ? d.head : d.body).appendChild(s);
    // })(document,window,'TalkMe')})();


  </script>
</body>

</html>
