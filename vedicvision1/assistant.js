/* CampusFit AI Assistant — Offline rules-based generator */
(function(){
  // Mount when script loads
  const launcher = document.createElement('button');
  launcher.className = 'cfai-launch';
  launcher.id = 'cfai-launch';
  launcher.textContent = '🧠 AI Assistant';
  document.body.appendChild(launcher);

  const shell = document.createElement('div');
  shell.className = 'cfai-wrap';
  shell.id = 'cfai-wrap';
  shell.innerHTML = `
    <div class="cfai">
      <div class="cfai-head">
        <h3>CampusFit Assistant</h3>
        <div class="status">online • instant</div>
      </div>
      <div class="cfai-log" id="cfai-log"></div>
      <div class="cfai-input">
        <input id="cfai-text" placeholder="Say anything… e.g., I'm tired and want fat loss">
        <button id="cfai-send">Send</button>
      </div>
    </div>
  `;
  document.body.appendChild(shell);

  const toast = document.createElement('div');
  toast.className = 'toast';
  toast.id = 'cfai-toast';
  toast.textContent = 'Saved ✔';
  document.body.appendChild(toast);

  const log = shell.querySelector('#cfai-log');
  const input = shell.querySelector('#cfai-text');
  const sendBtn = shell.querySelector('#cfai-send');

  const QUICK_MOOD = ['tired','stressed','energetic','sore','unmotivated','focused','okay'];
  const QUICK_GOAL = ['weight loss','muscle gain','endurance','recovery'];
  const QUICK_TIME = ['15','20','30','45','60'];
  const QUICK_EQUIP = ['none','bodyweight','bands','dumbbells','barbell'];
  const QUICK_DIET = ['veg','non-veg','vegan','no preference'];

  const STATE = {
    step: 0,
    mood: null,
    goal: null,
    minutes: 30,
    equip: 'bodyweight',
    diet: 'no preference',
    lastPlan: null
  };

  const RE = {
    tired: /(tired|sleepy|exhaust(ed|ion)|fatigue|low energy)/i,
    stressed: /(stress|stressed|anxious|anxiety|overwhelmed)/i,
    energetic: /(energetic|pumped|excited|great|amazing)/i,
    sore: /(sore|stiff|aching|ache)/i,
    unmotivated: /(lazy|no mood|unmotivated|don'?t feel like)/i,
    focused: /(focused|determined|ready|on track)/i,
  };

  function openClose(){
    shell.style.display = shell.style.display === 'flex' ? 'none' : 'flex';
    if (shell.style.display === 'flex' && STATE.step === 0) intro();
  }

  function intro(){
    log.innerHTML = '';
    bot(`Hi! I’ll tailor a **workout + diet** plan.\nHow are you feeling today?`,
      quickRow(QUICK_MOOD, (t)=>{ user(t); setTimeout(()=>collectMood(t),200); })
    );
    STATE.step = 1;
  }

  function detectMood(text){
    for (const k of Object.keys(RE)){ if (RE[k].test(text)) return k; }
    return null;
  }

  function collectMood(text){
    const m = detectMood(text) || text.toLowerCase().trim();
    STATE.mood = m;
    bot(`Got it — **${cap(m)}**.\nWhat’s your main goal?`,
      quickRow(QUICK_GOAL, (t)=>{ user(t); setTimeout(()=>collectGoal(t),200); })
    );
    STATE.step = 2;
  }

  function collectGoal(text){
    const t = text.toLowerCase();
    const goal = closestGoal(t);
    STATE.goal = goal;
    bot(`How many minutes do you have today?`,
      quickRow(QUICK_TIME, (t)=>{ user(t+' mins'); setTimeout(()=>collectTime(t),200); })
    );
    STATE.step = 3;
  }

  function collectTime(text){
    const n = parseInt(String(text).match(/\d+/)?.[0] || '30', 10);
    STATE.minutes = Math.max(10, Math.min(120, n));
    bot(`Any equipment available?`,
      quickRow(QUICK_EQUIP, (t)=>{ user(t); setTimeout(()=>collectEquip(t),200); })
    );
    STATE.step = 4;
  }

  function collectEquip(text){
    STATE.equip = text.toLowerCase();
    bot(`Diet preference?`,
      quickRow(QUICK_DIET, (t)=>{ user(t); setTimeout(()=>collectDiet(t),200); })
    );
    STATE.step = 5;
  }

  function collectDiet(text){
    STATE.diet = text.toLowerCase();
    generatePlan();
    STATE.step = 6;
  }

  function quickRow(items, handler){
    const r = document.createElement('div');
    r.className = 'quick-row';
    items.forEach(label=>{
      const b = document.createElement('div');
      b.className = 'quick';
      b.textContent = label;
      b.addEventListener('click', ()=>handler(label));
      r.appendChild(b);
    });
    return r;
  }

  function cap(s){ return s ? s.charAt(0).toUpperCase()+s.slice(1) : s; }

  function bot(text, extras){
    const row = document.createElement('div'); row.className = 'cfai-msg bot';
    const bubble = document.createElement('div'); bubble.className = 'bubble'; bubble.innerHTML = text;
    row.appendChild(bubble);
    if (extras) row.appendChild(extras);
    log.appendChild(row); scrollDown();
  }

  function user(text){
    const row = document.createElement('div'); row.className = 'cfai-msg user';
    const bubble = document.createElement('div'); bubble.className = 'bubble'; bubble.textContent = text;
    row.appendChild(bubble);
    log.appendChild(row); scrollDown();
  }

  function scrollDown(){ log.scrollTop = log.scrollHeight; }

  function closestGoal(t){
    if (/loss|fat|cut/i.test(t)) return 'weight loss';
    if (/muscle|strength|bulk/i.test(t)) return 'muscle gain';
    if (/endurance|cardio|run/i.test(t)) return 'endurance';
    if (/recover|rest|injury/i.test(t)) return 'recovery';
    return 'weight loss';
  }

  function equipKey(e){
    if (/dumbbell|db|barbell|weight/i.test(e)) return 'dumbbells';
    if (/bodyweight/.test(e)) return 'bodyweight';
    if (/band/.test(e)) return 'bands';
    if (/none|no/.test(e)) return 'none';
    return 'bodyweight';
  }

  function generatePlan(){
    const plan = buildPlan({
      mood: STATE.mood, goal: STATE.goal, minutes: STATE.minutes,
      equip: equipKey(STATE.equip), diet: STATE.diet
    });
    STATE.lastPlan = plan;
    localStorage.setItem('cfai_last_plan', JSON.stringify({state:STATE, plan}));

    const card = document.createElement('div');
    card.className = 'card';
    card.innerHTML = `
      <h4>Today’s Plan — ${cap(STATE.goal)} • ${STATE.minutes} min • ${cap(STATE.mood)}</h4>
      <section><strong>Workout</strong><br>${plan.workout.map(x=>'• '+x).join('<br>')}</section>
      <hr class="sep">
      <section><strong>Meals</strong><br>${plan.meals.map(x=>'• '+x).join('<br>')}</section>
      <hr class="sep">
      <section><strong>Hydration & Recovery</strong><br>${plan.recovery.map(x=>'• '+x).join('<br>')}</section>
    `;

    const actions = document.createElement('div'); actions.className = 'actions';
    const regen = btn('↻ Regenerate', ()=>generatePlan());
    const shorter = btn('–10 min', ()=>{ STATE.minutes=Math.max(10,STATE.minutes-10); generatePlan(); });
    const longer = btn('+10 min', ()=>{ STATE.minutes=Math.min(120,STATE.minutes+10); generatePlan(); });
    const copy = btn('🔗 Copy Summary', ()=>navigator.clipboard.writeText(planText(plan)));
    const save = btn('💾 Save', ()=>toastShow('Saved ✔'));
    actions.append(regen, shorter, longer, copy, save);

    bot(`Here’s your tailored plan:`, card);
    const row = document.createElement('div'); row.className='cfai-msg bot';
    const bubble = document.createElement('div'); bubble.className='bubble'; bubble.appendChild(actions);
    row.appendChild(bubble); log.appendChild(row); scrollDown();

    bot(`Want to tweak it? Try: “more strength”, “more cardio”, “make it vegan”, “I’m sore” or “shorter”.`);
  }

  function btn(label, fn){
    const b = document.createElement('button'); b.className='btn'; b.textContent = label; b.addEventListener('click', fn); return b;
  }

  function planText(p){
    return `CampusFit — AI Assistant Plan
Goal: ${STATE.goal} | Mood: ${STATE.mood} | Time: ${STATE.minutes} mins | Equip: ${STATE.equip} | Diet: ${STATE.diet}

Workout:
- ${p.workout.join('\n- ')}

Meals:
- ${p.meals.join('\n- ')}

Hydration & Recovery:
- ${p.recovery.join('\n- ')}`;
  }

  // Knowledge base + generator (rules)
  function buildPlan({mood, goal, minutes, equip, diet}){
    const warmups = [
      '3–5 min brisk walk + joint circles',
      '30s each: high knees, butt kicks, jacks',
      'Dynamic: leg swings, hip openers, arm circles'
    ];
    const cooldown = [
      '3–5 min easy walk + nasal breathing',
      'Static stretches: hamstrings/hips/chest (20–30s)',
      '2–3 min gentle foam rolling'
    ];

    // Intensity scale by mood
    const moodLow = /tired|sore|stressed|unmotivated/i.test(mood||'');
    const moodHigh = /energetic|focused/i.test(mood||'');
    const sets = moodHigh ? 3 : (moodLow ? 2 : 2);
    const workBlock = Math.max(10, Math.round((minutes - 8) * 0.75));

    // Workout library by goal + equipment
    const lib = {
      'weight loss': {
        none:       ['HIIT 30s on/30s off x '+(sets*4), 'Sit-to-stand 3x12', 'Brisk walk '+workBlock+' min'],
        bodyweight: ['Circuit: squats x15, push-ups x8–12, lunges x10/leg (x'+sets+')', 'Mountain climbers 3x30s', 'Walk/jog '+workBlock+' min'],
        bands:      ['Band squats x15', 'Band rows x12', 'Band presses x12', 'Intervals '+workBlock+' min'],
        dumbbells:  ['Goblet squat x12', 'DB row x12', 'DB press x10 (x'+sets+')', 'Skipping/steady cardio '+workBlock+' min'],
      },
      'muscle gain': {
        none:       ['Slow push-ups '+sets+'x6–10', 'Split squats '+sets+'x10/leg', 'Table rows '+sets+'x8–10'],
        bodyweight: ['Push-ups '+sets+'x8–12', 'Squats '+sets+'x12–15', 'Glute bridge '+sets+'x12–15', 'Tempo negatives'],
        bands:      ['Band chest press '+sets+'x12', 'Band row '+sets+'x12', 'Band RDL '+sets+'x12'],
        dumbbells:  ['Goblet squat '+sets+'x10–12', 'DB bench/press '+sets+'x8–12', 'DB row '+sets+'x10–12', 'RDL '+sets+'x10'],
      },
      'endurance': {
        none:       ['Brisk walk '+workBlock+' min', 'Stair climbs 6–10 flights', 'Core: dead bug '+sets+'x10/side'],
        bodyweight: ['Zone 2 jog/cycle '+workBlock+' min', 'Cadence drills 4x60s', 'Plank '+sets+'x30–45s'],
        bands:      ['Band marches 3x40s', 'Light intervals '+workBlock+' min', 'Core: bird dog '+sets+'x10/side'],
        dumbbells:  ['Tempo step-ups '+sets+'x10/leg', 'Farmer carry 4x40m', 'Steady cardio '+workBlock+' min'],
      },
      'recovery': {
        none:       ['Breathwork 5 min (4-6 cadence)', 'Mobility flow 10 min', 'Walk 10–15 min'],
        bodyweight: ['Gentle yoga 15–20 min', 'Glute bridge 2x12', 'Side-lying rotation 2x10'],
        bands:      ['Band pull-aparts 2x15', 'Thoracic openers', 'Light walk 10–15 min'],
        dumbbells:  ['Very light goblet squat 2x12', 'Farmer carry easy 3x20m', 'Walk 10–15 min'],
      }
    };

    const gKey = ['weight loss','muscle gain','endurance','recovery'].includes(goal) ? goal : 'weight loss';
    const eKey = lib[gKey][equip] ? equip : 'bodyweight';
    let workout = (lib[gKey][eKey] || []).slice(0);

    // Mood modifiers
    if (moodLow){
      workout = workout.map(w => w.replace(/x\s?(\d+)/, (m,n)=>'x '+Math.max(1, (+n-1)) ) );
      workout.unshift('Low-intensity warm-up (RPE 4–5)');
    } else if (moodHigh){
      workout.push('Optional finisher: 3x30s fast / 30s easy');
    }

    // Meal library by goal + diet
    const meals = mealPlan(gKey, diet);

    const recovery = [
      `Hydration target: ~${Math.max(2, Math.round(minutes/20)+2)} L today`,
      'Add electrolytes if sweating (water + lemon + pinch of salt)',
      'Post-workout: protein + carbs within 60 min',
      moodLow ? 'Sleep focus: aim 7–9h, dim screens 60 min before bed' : 'Light stretch 5–10 min before bed',
      'Cool-down: '+cooldown[0]
    ];

    workout = ['Warm-up: '+warmups[0], ...workout, 'Cool-down: '+cooldown[0]];
    return { workout, meals, recovery };
  }

  function mealPlan(goal, diet){
    const vegan = /vegan/.test(diet||'');
    const veg = /veg/.test(diet||'') && !vegan;
    const nv = /non-veg|nonveg|chicken|egg|fish/.test(diet||'');

    const base = {
      'weight loss': [
        vegan ? 'Tofu & veggie stir-fry + quinoa' :
        veg ? 'Sprout salad + dal + brown rice (small)' :
        'Grilled chicken + salad + quinoa (small)',
        'Oats + chia + berries / Poha with veggies',
        vegan ? 'Soy yogurt + fruit' : 'Curd/Greek yogurt + fruit'
      ],
      'muscle gain': [
        vegan ? 'Tofu tikka wrap + hummus' :
        veg ? 'Paneer bhurji + chapati + salad' :
        'Egg omelette + whole-wheat toast + avocado',
        'Milk/soy milk + banana + peanut butter smoothie',
        nv ? 'Brown rice + chicken + veggies' : (veg ? 'Brown rice + dal/paneer + veggies' : 'Brown rice + lentils + veggies')
      ],
      'endurance': [
        vegan ? 'PB banana smoothie + oats' :
        veg ? 'Upma with veggies + curd (or soy curd)' :
        'Egg sandwich + fruit',
        'Dates/banana pre-workout; rice + dal/paneer/chicken post',
        'Electrolyte lemonade (water + lemon + honey + pinch salt)'
      ],
      'recovery': [
        vegan ? 'Lentil soup + sourdough' :
        veg ? 'Khichdi + ghee + curd (or soy curd)' :
        'Bone broth or chicken soup + rice',
        vegan ? 'Tofu + sweet potato + greens' : 'Paneer/chicken + sweet potato + greens',
        'Magnesium-rich: banana, dark chocolate (small), nuts'
      ]
    };
    return base[goal] || base['weight loss'];
  }

  // Adjustments via free chat after plan
  function handleFreeText(text){
    const t = text.toLowerCase();
    if (STATE.step===0) { intro(); return; }
    if (STATE.step===1) { collectMood(t); return; }
    if (STATE.step===2) { collectGoal(t); return; }
    if (STATE.step===3) { collectTime(t); return; }
    if (STATE.step===4) { collectEquip(t); return; }
    if (STATE.step===5) { collectDiet(t); return; }

    if (/short(er)?|less/i.test(t)){ STATE.minutes=Math.max(10,STATE.minutes-10); generatePlan(); return; }
    if (/long(er)?|more time/i.test(t)){ STATE.minutes=Math.min(120,STATE.minutes+10); generatePlan(); return; }
    if (/more (cardio|running|hiit)/i.test(t)){ STATE.goal='endurance'; generatePlan(); return; }
    if (/more (strength|muscle|weights|bulk)/i.test(t)){ STATE.goal='muscle gain'; generatePlan(); return; }
    if (/recover|rest|sore/i.test(t)){ STATE.goal='recovery'; STATE.mood='sore'; generatePlan(); return; }
    if (/veg(an)?/i.test(t)){ STATE.diet = t.includes('vegan')?'vegan':'veg'; generatePlan(); return; }
    if (/non[- ]?veg|chicken|egg|fish/i.test(t)){ STATE.diet = 'non-veg'; generatePlan(); return; }
    if (/tired|stressed|energetic|sore|unmotivated|focused|okay/i.test(t)){ STATE.mood = t.match(/tired|stressed|energetic|sore|unmotivated|focused|okay/)[0]; generatePlan(); return; }

    bot('Try: “shorter”, “more strength”, “more cardio”, “make it vegan”, or tell me your mood again.');
  }

  function toastShow(text){ toast.textContent=text; toast.style.display='block'; setTimeout(()=>toast.style.display='none',1400); }

  // Wire up UI
  launcher.addEventListener('click', openClose);
  sendBtn.addEventListener('click', ()=>{
    const v = input.value.trim(); if (!v) return;
    user(v); input.value=''; handleFreeText(v);
  });
  input.addEventListener('keydown', (e)=>{ if (e.key==='Enter'){ e.preventDefault(); sendBtn.click(); } });

  // Optional: autostart if you want
  // intro();
})();
