var interval;
self.onmessage = function(e){
  switch (e.data[0]) {
    case 'start':
      if(interval==null) {
        var func = e.data[1];
        var intervalTime = e.data[2];
        interval = setInterval(function () {
          self.postMessage(func);
        }, intervalTime);
      }
      break;
    case 'stop':
      clearInterval(interval);
      interval=null;
      break;
    case 'timeout':
      func = e.data[1];
      intervalTime = e.data[2];
      setTimeout(function () {
        self.postMessage(func);
      }, intervalTime);
  }
};