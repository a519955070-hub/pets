/**
 * 宠物 AI 助手 - 核心逻辑
 * 方案A：项目后端代理 MiMo API
 * 方案B：本地 Mock 回退
 */

// ==================== API 配置 ====================
const AI_CONFIG = {
  enabled: true,
  apiUrl: '/api/ai/recommend',
  mockFallback: false
};

// ==================== Mock 数据库 ====================

const PET_DB = {
  dog: {
    emoji: '🐕', name: '狗狗',
    breeds: [
      { name: '金毛寻回犬', emoji: '🦮', match: '温顺友善，适合新手', tags: ['温顺', '友善', '新手友好'] },
      { name: '柴犬', emoji: '🐕', match: '独立聪明，颜值高', tags: ['独立', '聪明', '颜值高'] },
      { name: '比熊犬', emoji: '🐩', match: '小型犬，适合小户型', tags: ['小型', '活泼', '少掉毛'] },
      { name: '边境牧羊犬', emoji: '🐕‍🦺', match: '智商第一，需要运动', tags: ['聪明', '运动', '训练好'] },
    ]
  },
  cat: {
    emoji: '🐱', name: '猫咪',
    breeds: [
      { name: '英国短毛猫', emoji: '🐱', match: '安静独立，适合上班族', tags: ['安静', '独立', '低维护'] },
      { name: '布偶猫', emoji: '😺', match: '温顺粘人，像狗一样', tags: ['温顺', '粘人', '大型猫'] },
      { name: '橘猫', emoji: '🐈', match: '性格好，好养活', tags: ['亲人', '好养', '活泼'] },
      { name: '波斯猫', emoji: '🐈‍⬛', match: '安静优雅，适合安静家庭', tags: ['安静', '优雅', '低活动'] },
    ]
  },
  rabbit: {
    emoji: '🐰', name: '兔子',
    breeds: [
      { name: '荷兰侏儒兔', emoji: '🐰', match: '小巧可爱，安静', tags: ['小型', '安静', '低噪音'] },
      { name: '垂耳兔', emoji: '🐇', match: '温顺，适合小孩', tags: ['温顺', '亲人', '适合小孩'] },
    ]
  },
  fish: {
    emoji: '🐠', name: '鱼',
    breeds: [
      { name: '金鱼', emoji: '🐟', match: '低维护，适合忙碌人群', tags: ['低维护', '安静', '观赏'] },
      { name: '锦鲤', emoji: '🐠', match: '寓意好，适合大空间', tags: ['观赏', '寓意好', '大型'] },
    ]
  }
};

// 关键词匹配规则
const RULES = [
  {
    keywords: ['新手', '第一次', '没养过', '入门'],
    pets: ['dog', 'cat'],
    reason: '作为新手，建议选择性格温顺、好养活的宠物',
    tips: ['金毛和英短都是公认的新手友好品种', '建议先了解基本饲养知识再入手', '准备好宠物医院联系方式']
  },
  {
    keywords: ['小孩', '孩子', '儿童', '宝宝'],
    pets: ['dog', 'rabbit'],
    reason: '家有小孩，推荐性格温顺、互动性强的宠物',
    tips: ['金毛、拉布拉多与小孩相处极好', '避免选择攻击性强的品种', '教导孩子正确与宠物互动']
  },
  {
    keywords: ['上班', '忙', '没时间', '工作'],
    pets: ['cat', 'fish'],
    reason: '工作繁忙的人群，推荐独立性强、低维护的宠物',
    tips: ['猫咪独立性强，可以独处较长时间', '鱼类几乎不需要陪伴', '建议自动喂食器 + 自动饮水机']
  },
  {
    keywords: ['小户型', '小房子', '公寓', '租房'],
    pets: ['cat', 'rabbit', 'fish'],
    reason: '小空间适合体型小、活动量低的宠物',
    tips: ['猫咪适应小空间能力强', '避免大型犬，活动量需求大', '兔子也是不错的选择']
  },
  {
    keywords: ['安静', '不吵', '不叫'],
    pets: ['cat', 'fish', 'rabbit'],
    reason: '想要安静的宠物，猫咪和鱼类是最佳选择',
    tips: ['猫咪叫声轻柔，不扰邻', '鱼类完全无声', '避免选择爱叫的犬种']
  },
  {
    keywords: ['预算', '便宜', '不贵', '3000', '2000', '1000'],
    pets: ['cat', 'rabbit', 'fish'],
    reason: '预算有限时，猫咪和小型宠物是性价比之选',
    tips: ['橘猫价格亲民，性格好', '兔子购买成本低，日常花费少', '鱼类是最经济的宠物选择']
  },
  {
    keywords: ['猫', '喵'],
    pets: ['cat'],
    reason: '你想养猫，以下是适合你的猫咪品种',
    tips: ['定期驱虫和疫苗是必须的', '准备猫砂盆、猫抓板等基础用品', '绝育可以减少很多麻烦']
  },
  {
    keywords: ['狗', '汪', '犬'],
    pets: ['dog'],
    reason: '你想养狗，以下是适合你的犬种推荐',
    tips: ['每天需要遛狗，保证运动量', '定期打疫苗和驱虫', '训练从幼犬期开始效果最好']
  }
];

const DEFAULT_RULE = {
  pets: ['dog', 'cat'],
  reason: '根据你的描述，为你推荐以下宠物',
  tips: ['选择宠物前建议充分了解该品种特性', '考虑自己的生活方式和时间投入', '宠物是长期陪伴，请认真对待']
};

// ==================== 核心逻辑 ====================

// 分析用户输入，匹配规则
function analyzeInput(input) {
  const text = input.toLowerCase();
  for (const rule of RULES) {
    if (rule.keywords.some(kw => text.includes(kw))) {
      return rule;
    }
  }
  return DEFAULT_RULE;
}

// 从匹配规则中取推荐品种
function getRecommendedBreeds(petTypes) {
  const result = [];
  petTypes.forEach(type => {
    const pet = PET_DB[type];
    if (pet) {
      // 每种类型取前2个品种
      pet.breeds.slice(0, 2).forEach(breed => {
        result.push({ ...breed, petType: pet.name });
      });
    }
  });
  return result.slice(0, 4);
}

// 渲染推荐结果
function renderResult(rule, breeds, userInput) {
  const now = new Date();
  document.getElementById('resultTime').textContent =
    now.toLocaleTimeString('zh-CN', { hour: '2-digit', minute: '2-digit' });

  const breedsHtml = breeds.map(b => `
    <div class="pet-recommend-card">
      <div class="pet-recommend-card__emoji">${b.emoji}</div>
      <p class="pet-recommend-card__name">${b.name}</p>
      <p class="pet-recommend-card__match">${b.match}</p>
    </div>
  `).join('');

  const tipsHtml = rule.tips.map(t => `<li>${t}</li>`).join('');

  document.getElementById('resultBody').innerHTML = `
    <div class="advice-section">
      <h3 class="advice-section__title">🎯 推荐宠物</h3>
      <div class="pet-recommend">${breedsHtml}</div>
    </div>
    <div class="advice-section">
      <h3 class="advice-section__title">💡 推荐理由</h3>
      <ul class="advice-list"><li>${rule.reason}</li></ul>
    </div>
    <div class="advice-section">
      <h3 class="advice-section__title">📋 饲养建议</h3>
      <ul class="advice-list">${tipsHtml}</ul>
    </div>
  `;

  addHistory(userInput);
}

// ==================== UI 控制 ====================

function setState(state) {
  document.getElementById('aiLoading').className = 'ai-loading' + (state === 'loading' ? ' visible' : '');
  document.getElementById('aiError').className = 'ai-error' + (state === 'error' ? ' visible' : '');
  document.getElementById('aiResult').className = 'ai-result' + (state === 'result' ? ' visible' : '');
  document.getElementById('submitBtn').disabled = state === 'loading';
}

// 主入口：优先调用真实 API，失败或未启用则回退 Mock
async function getRecommendation() {
  const input = document.getElementById('userInput').value.trim();
  if (!input) { alert('请先描述你的养宠需求'); return; }

  setState('loading');

  if (AI_CONFIG.enabled) {
    try {
      const res = await fetch(AI_CONFIG.apiUrl, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          message: input
        })
      });

      if (!res.ok) {
        throw new Error('请求失败，HTTP ' + res.status);
      }

      const data = await res.json();
      if (!data || data.code !== 1 || !data.data || !data.data.result) {
        throw new Error((data && data.msg) || 'AI 服务返回异常');
      }

      renderResultFromAPI(data.data.result, input);
      setState('result');
      return;
    } catch (e) {
      console.warn('AI 接口调用失败：', e.message);
      if (!AI_CONFIG.mockFallback) {
        document.getElementById('aiErrorText').textContent = e.message || 'AI 服务暂时不可用，请稍后再试';
        setState('error');
        return;
      }
    }
  }

  // Mock 回退
  setTimeout(() => {
    try {
      const rule = analyzeInput(input);
      const breeds = getRecommendedBreeds(rule.pets);
      renderResult(rule, breeds, input);
      setState('result');
    } catch (e) {
      document.getElementById('aiErrorText').textContent = '分析失败，请重试';
      setState('error');
    }
  }, 500 + Math.random() * 700);
}

function esc(str) {
  return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
}

// 渲染真实 API 返回的结果
function renderResultFromAPI(result, userInput) {
  const now = new Date();
  document.getElementById('resultTime').textContent =
    now.toLocaleTimeString('zh-CN', { hour: '2-digit', minute: '2-digit' });

  const breedsHtml = result.breeds.map(b => `
    <div class="pet-recommend-card">
      <div class="pet-recommend-card__emoji">${/^\p{Emoji}/u.test(b.emoji) ? b.emoji : '🐾'}</div>
      <p class="pet-recommend-card__name">${esc(b.name)}</p>
      <p class="pet-recommend-card__match">${esc(b.match)}</p>
    </div>
  `).join('');

  const tipsHtml = result.tips.map(t => `<li>${esc(t)}</li>`).join('');

  document.getElementById('resultBody').innerHTML = `
    <div class="advice-section">
      <h3 class="advice-section__title">🎯 推荐宠物</h3>
      <div class="pet-recommend">${breedsHtml}</div>
    </div>
    <div class="advice-section">
      <h3 class="advice-section__title">💡 推荐理由</h3>
      <ul class="advice-list"><li>${esc(result.reason)}</li></ul>
    </div>
    <div class="advice-section">
      <h3 class="advice-section__title">📋 饲养建议</h3>
      <ul class="advice-list">${tipsHtml}</ul>
    </div>
  `;
  addHistory(userInput);
}

// 快捷提示词
function usePrompt(el) {
  document.getElementById('userInput').value = el.textContent;
  document.getElementById('userInput').focus();
}

// ==================== 历史记录 ====================

const HISTORY_KEY = 'ai_pet_history';

function addHistory(text) {
  let history = JSON.parse(localStorage.getItem(HISTORY_KEY) || '[]');
  history.unshift({ text, time: new Date().toLocaleTimeString('zh-CN', { hour: '2-digit', minute: '2-digit' }) });
  history = history.slice(0, 5); // 最多保留5条
  localStorage.setItem(HISTORY_KEY, JSON.stringify(history));
  renderHistory();
}

function renderHistory() {
  const history = JSON.parse(localStorage.getItem(HISTORY_KEY) || '[]');
  if (!history.length) return;

  const container = document.getElementById('aiHistory');
  const list = document.getElementById('historyList');
  container.style.display = 'block';

  list.innerHTML = '';
  history.forEach((item, i) => {
    const div = document.createElement('div');
    div.className = 'ai-history-item';
    div.innerHTML = `<span class="ai-history-item__text"></span><span class="ai-history-item__time">${item.time}</span>`;
    div.querySelector('.ai-history-item__text').textContent = item.text;
    div.addEventListener('click', () => reuseHistory(item.text));
    list.appendChild(div);
  });
}

function reuseHistory(text) {
  document.getElementById('userInput').value = text;
  getRecommendation();
}

// 页面初始化
document.addEventListener('DOMContentLoaded', () => {
  renderHistory();

  // 支持 Ctrl+Enter 提交
  document.getElementById('userInput').addEventListener('keydown', e => {
    if (e.key === 'Enter' && (e.ctrlKey || e.metaKey)) {
      getRecommendation();
    }
  });
});
