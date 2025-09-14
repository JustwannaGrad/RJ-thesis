window.MockData = (function(){
  const rnd = (min, max) => Math.random() * (max - min) + min;

  const ranges = {
    pm25: { normal:[6,12], moderate:[13,28], poor:[29,52], severe:[60,120] },
    pm10: { normal:[10,40], moderate:[41,90], poor:[91,180], severe:[200,300] },
    co2:  { normal:[450,800], moderate:[801,980], poor:[981,1400], severe:[1500,2200] },
    voc:  { normal:[50,180], moderate:[200,500], poor:[600,1600], severe:[1800,3000] },
    temp: { normal:[22,26], moderate:[26,30], poor:[30,34], severe:[35,38] },
    hum:  { normal:[45,60], moderate:[60,68], poor:[68,78], severe:[80,95] }
  };

  function jitter(base, spread){
    return base + (Math.random()-0.5) * spread;
  }

  function generatePoint(){
    // Mostly normal with occasional spikes
    function pick(sensor){
      const r = Math.random();
      const g = ranges[sensor];
      let base;
      if (r < 0.78) base = rnd(...g.normal);
      else if (r < 0.9) base = rnd(...g.moderate);
      else if (r < 0.97) base = rnd(...g.poor);
      else base = rnd(...g.severe);
      return +base.toFixed(sensor==='voc'?2:1);
    }

    return {
      timestamp: Date.now(),
      pm25: pick('pm25'),
      pm10: pick('pm10'),
      co2:  Math.round(pick('co2')),
      voc:  +pick('voc').toFixed(2),
      temp: +jitter(25, 3).toFixed(1),
      hum:  +jitter(55, 12).toFixed(1)
    };
  }

  function start(onData){
    // emit every 2s
    onData(generatePoint());
    setInterval(()=> onData(generatePoint()), 2000);
  }

  function generateHistory(sensor, range){
    const now = Date.now();
    let totalMinutes = 24*60;
    if (range === '1h') totalMinutes = 60;
    if (range === '7d') totalMinutes = 7*24*60;
    if (range === '30d') totalMinutes = 30*24*60;

    const step = Math.max(1, Math.floor(totalMinutes / Math.min(totalMinutes, 240)));
    const labels = [];
    const series = [];

    for(let i = totalMinutes; i >= 0; i -= step){
      const t = new Date(now - i*60*1000);
      labels.push(t.toLocaleTimeString([], {hour:'2-digit', minute:'2-digit'}));
      series.push(generatePoint()[sensor]);
    }

    return { labels, series };
  }

  return { start, generateHistory };
})(); 