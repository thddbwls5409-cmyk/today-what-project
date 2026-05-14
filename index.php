<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="UTF-8">
<title>오늘 뭐 하지? 🎯</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
* { box-sizing: border-box; font-family: Arial, sans-serif; }

body {
  margin: 0;
  background: #f6f7fb;
  color: #222;
}

.container {
  max-width: 900px;
  margin: 0 auto;
  padding: 40px 20px;
}

.header {
  text-align: center;
  margin-bottom: 28px;
}

.header h1 {
  font-size: 34px;
  margin-bottom: 8px;
}

.header p {
  color: #666;
}

.card {
  background: white;
  border-radius: 22px;
  padding: 28px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.08);
  margin-bottom: 24px;
}

.tabs, .filter-group {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
}

.tab-btn, .filter-btn {
  border: none;
  padding: 11px 16px;
  border-radius: 30px;
  background: #eef0f5;
  cursor: pointer;
  font-size: 14px;
}

.tab-btn.active, .filter-btn.active {
  background: #222;
  color: white;
}

.section-title {
  font-size: 18px;
  font-weight: bold;
  margin: 22px 0 14px;
}

select {
  width: 100%;
  padding: 13px;
  border-radius: 12px;
  border: 1px solid #ddd;
  margin-bottom: 12px;
  font-size: 15px;
}

.result-box {
  text-align: center;
  padding: 36px 20px;
  border-radius: 20px;
  background: #fff7e6;
  border: 1px solid #f1dfbd;
  margin-top: 22px;
}

.result-emoji {
  font-size: 66px;
  margin-bottom: 12px;
}

.result-category {
  color: #888;
  font-size: 14px;
  margin-bottom: 8px;
}

.result-title {
  font-size: 36px;
  font-weight: 800;
  margin-bottom: 12px;
}

.result-desc {
  color: #666;
  line-height: 1.6;
}

.main-btn {
  width: 100%;
  border: none;
  background: #ff8a00;
  color: white;
  padding: 15px;
  border-radius: 14px;
  font-size: 17px;
  font-weight: bold;
  cursor: pointer;
  margin-top: 18px;
}

.main-btn:disabled {
  background: #bbb;
  cursor: not-allowed;
}

.map-btn {
  display: inline-block;
  margin-top: 18px;
  padding: 12px 18px;
  background: #03c75a;
  color: white;
  text-decoration: none;
  border-radius: 12px;
  font-weight: bold;
  font-size: 14px;
}

.history-list {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
}

.history-item {
  background: #f1f2f6;
  padding: 10px 14px;
  border-radius: 20px;
  font-size: 14px;
}

.notice {
  color: #888;
  font-size: 14px;
}
</style>
</head>

<body>
<div class="container">

  <div class="header">
    <h1>✨ 오늘 뭐 하지?</h1>
    <p>점심, 퇴근 후 활동, 공부, 운동까지 상황에 맞게 추천해주는 플랫폼</p>
  </div>

  <div class="card">
    <div class="tabs">
      <button class="tab-btn active" onclick="changeMode('lunch', this)">🍱 점심 추천</button>
      <button class="tab-btn" onclick="changeMode('evening', this)">🌙 퇴근 후 추천</button>
      <button class="tab-btn" onclick="changeMode('study', this)">📚 공부 추천</button>
      <button class="tab-btn" onclick="changeMode('workout', this)">💪 운동 추천</button>
      <a href="history.php" class="map-btn" style="background:#222;">
  📅 날짜별 기록 보기
</a>
    </div>

    <div class="section-title" id="categoryTitle">카테고리 선택</div>
    <div class="filter-group" id="categoryButtons"></div>

    <div class="section-title">오늘의 상태</div>
    <select id="mood"></select>

    <div class="result-box">
      <div class="result-emoji" id="resultEmoji">🍽️</div>
      <div class="result-category" id="resultCategory">추천 대기 중</div>
      <div class="result-title" id="resultTitle">?</div>
      <div class="result-desc" id="resultDesc">버튼을 누르면 오늘의 추천 결과를 보여드릴게요.</div>

      <a id="mapLink" class="map-btn" href="#" target="_blank" style="display:none;">
        📍 네이버 지도에서 근처 보기
      </a>
    </div>

    <button class="main-btn" onclick="recommendItem()">추천받기</button>
  </div>

  <div class="card">
    <div class="section-title" style="margin-top:0;">최근 추천 목록</div>
    <div class="history-list" id="historyList">
      <span class="notice">아직 추천 기록이 없습니다.</span>
    </div>
  </div>

</div>

<script>
let currentMode = 'lunch';
let selectedCategory = '전체';
let history = [];

const data = {
  lunch: {
    title: '점심 추천',
    defaultEmoji: '🍽️',
    map: true,
    categories: ['전체', '한식', '중식', '일식', '양식', '분식', '패스트푸드'],
    moods: [
      { value: '아무거나', text: '아무거나 좋아요' },
      { value: '든든한', text: '든든하게 먹고 싶어요' },
      { value: '가벼운', text: '가볍게 먹고 싶어요' },
      { value: '매운', text: '매운 게 먹고 싶어요' },
      { value: '따뜻한', text: '따뜻한 국물이 좋아요' }
    ],
    items: [
      { name: '김치찌개', category: '한식', tags: ['든든한', '따뜻한'], emoji: '🍲' },
      { name: '된장찌개', category: '한식', tags: ['든든한', '따뜻한'], emoji: '🍲' },
      { name: '제육볶음', category: '한식', tags: ['든든한', '매운'], emoji: '🥘' },
      { name: '비빔밥', category: '한식', tags: ['가벼운', '든든한'], emoji: '🍚' },
      { name: '칼국수', category: '한식', tags: ['따뜻한'], emoji: '🍜' },

      { name: '짜장면', category: '중식', tags: ['든든한'], emoji: '🍜' },
      { name: '짬뽕', category: '중식', tags: ['매운', '따뜻한'], emoji: '🍜' },
      { name: '볶음밥', category: '중식', tags: ['든든한'], emoji: '🍛' },

      { name: '초밥', category: '일식', tags: ['가벼운'], emoji: '🍣' },
      { name: '돈카츠', category: '일식', tags: ['든든한'], emoji: '🍱' },
      { name: '라멘', category: '일식', tags: ['따뜻한', '든든한'], emoji: '🍜' },

      { name: '파스타', category: '양식', tags: ['든든한'], emoji: '🍝' },
      { name: '샐러드', category: '양식', tags: ['가벼운'], emoji: '🥗' },

      { name: '떡볶이', category: '분식', tags: ['매운'], emoji: '🌶️' },
      { name: '김밥', category: '분식', tags: ['가벼운'], emoji: '🍙' },
      { name: '라볶이', category: '분식', tags: ['매운', '든든한'], emoji: '🍜' },

      { name: '햄버거', category: '패스트푸드', tags: ['든든한'], emoji: '🍔' },
      { name: '샌드위치', category: '패스트푸드', tags: ['가벼운'], emoji: '🥪' },
      { name: '치킨버거', category: '패스트푸드', tags: ['든든한'], emoji: '🍔' }
    ]
  },

  evening: {
    title: '퇴근 후 추천',
    defaultEmoji: '🌙',
    map: true,
    categories: ['전체', '휴식', '외출', '취미', '힐링', '정리'],
    moods: [
      { value: '아무거나', text: '아무거나 좋아요' },
      { value: '피곤한', text: '오늘은 피곤해요' },
      { value: '스트레스', text: '스트레스 풀고 싶어요' },
      { value: '가성비', text: '돈은 적게 쓰고 싶어요' },
      { value: '활동적', text: '밖에 나가고 싶어요' }
    ],
    items: [
      { name: '집에서 영화 보기', category: '휴식', tags: ['피곤한', '가성비'], emoji: '🎬' },
      { name: '동네 산책하기', category: '힐링', tags: ['피곤한', '가성비'], emoji: '🚶' },
      { name: '카페 가기', category: '외출', tags: ['활동적', '힐링'], emoji: '☕' },
      { name: '혼밥 맛집 가기', category: '외출', tags: ['스트레스', '활동적'], emoji: '🍽️' },
      { name: '방 정리하기', category: '정리', tags: ['가성비'], emoji: '🧹' },
      { name: '게임하기', category: '취미', tags: ['스트레스', '가성비'], emoji: '🎮' },
      { name: '드라이브하기', category: '외출', tags: ['스트레스', '활동적'], emoji: '🚗' }
    ]
  },

  study: {
    title: '공부 추천',
    defaultEmoji: '📚',
    map: false,
    categories: ['전체', '개발', 'SQL', '면접', '포트폴리오', '자격증'],
    moods: [
      { value: '아무거나', text: '아무거나 좋아요' },
      { value: '짧게', text: '짧게만 하고 싶어요' },
      { value: '집중', text: '집중해서 하고 싶어요' },
      { value: '실무', text: '실무에 도움되는 걸 하고 싶어요' },
      { value: '가볍게', text: '부담 없이 하고 싶어요' }
    ],
    items: [
      { name: 'SQL JOIN 복습', category: 'SQL', tags: ['짧게', '실무'], emoji: '🗄️' },
      { name: 'Java 문법 정리', category: '개발', tags: ['가볍게', '실무'], emoji: '☕' },
      { name: 'Spring Controller 흐름 복습', category: '개발', tags: ['집중', '실무'], emoji: '🌱' },
      { name: 'CS 면접 질문 5개 정리', category: '면접', tags: ['짧게', '실무'], emoji: '📝' },
      { name: '포트폴리오 문장 다듬기', category: '포트폴리오', tags: ['가볍게', '실무'], emoji: '💼' },
      { name: '정보처리기사 개념 1파트 복습', category: '자격증', tags: ['집중'], emoji: '📖' }
    ]
  },

  workout: {
    title: '운동 추천',
    defaultEmoji: '💪',
    map: false,
    categories: ['전체', '홈트', '유산소', '스트레칭', '근력', '가벼운 운동'],
    moods: [
      { value: '아무거나', text: '아무거나 좋아요' },
      { value: '가볍게', text: '가볍게 하고 싶어요' },
      { value: '땀나게', text: '땀나게 하고 싶어요' },
      { value: '짧게', text: '10분만 하고 싶어요' },
      { value: '피곤한', text: '피곤해서 무리하긴 싫어요' }
    ],
    items: [
      { name: '10분 전신 스트레칭', category: '스트레칭', tags: ['가볍게', '짧게', '피곤한'], emoji: '🧘' },
      { name: '동네 20분 산책', category: '가벼운 운동', tags: ['가볍게', '피곤한'], emoji: '🚶' },
      { name: '스쿼트 3세트', category: '근력', tags: ['짧게'], emoji: '🏋️' },
      { name: '러닝 20분', category: '유산소', tags: ['땀나게'], emoji: '🏃' },
      { name: '홈트 루틴 15분', category: '홈트', tags: ['땀나게', '짧게'], emoji: '💪' },
      { name: '플랭크 3세트', category: '근력', tags: ['짧게'], emoji: '🔥' }
    ]
  }
};

function changeMode(mode, button) {
  currentMode = mode;
  selectedCategory = '전체';

  document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
  button.classList.add('active');

  renderCategories();
  renderMoods();
  resetResult();
}

function renderCategories() {
  const wrapper = document.getElementById('categoryButtons');
  wrapper.innerHTML = '';

  data[currentMode].categories.forEach(category => {
    const btn = document.createElement('button');
    btn.className = category === '전체' ? 'filter-btn active' : 'filter-btn';
    btn.innerText = category;
    btn.onclick = function() {
      selectCategory(category, btn);
    };
    wrapper.appendChild(btn);
  });
}

function renderMoods() {
  const moodSelect = document.getElementById('mood');
  moodSelect.innerHTML = '';

  data[currentMode].moods.forEach(mood => {
    const option = document.createElement('option');
    option.value = mood.value;
    option.innerText = mood.text;
    moodSelect.appendChild(option);
  });
}

function selectCategory(category, button) {
  selectedCategory = category;

  document.querySelectorAll('.filter-btn').forEach(btn => btn.classList.remove('active'));
  button.classList.add('active');
}

function resetResult() {
  const currentData = data[currentMode];

  document.getElementById('resultEmoji').innerText = currentData.defaultEmoji;
  document.getElementById('resultCategory').innerText = currentData.title;
  document.getElementById('resultTitle').innerText = '?';
  document.getElementById('resultDesc').innerText = '버튼을 누르면 오늘의 추천 결과를 보여드릴게요.';

  document.getElementById('mapLink').style.display = 'none';
}

function recommendItem() {
  const currentData = data[currentMode];
  const mood = document.getElementById('mood').value;

  let filteredItems = currentData.items;

  if (selectedCategory !== '전체') {
    filteredItems = filteredItems.filter(item => item.category === selectedCategory);
  }

  if (mood !== '아무거나') {
    const moodFiltered = filteredItems.filter(item => item.tags.includes(mood));

    if (moodFiltered.length > 0) {
      filteredItems = moodFiltered;
    }
  }

  if (filteredItems.length === 0) {
    alert('조건에 맞는 추천 항목이 없습니다.');
    return;
  }

  const button = document.querySelector('.main-btn');
  button.disabled = true;
  button.innerText = '추천 중...';

  let count = 0;
  const maxCount = 22;

  const roulette = setInterval(() => {
    const randomItem = filteredItems[Math.floor(Math.random() * filteredItems.length)];

    document.getElementById('resultEmoji').innerText = randomItem.emoji;
    document.getElementById('resultCategory').innerText = randomItem.category;
    document.getElementById('resultTitle').innerText = randomItem.name;
    document.getElementById('resultDesc').innerText = '오늘의 추천을 고르는 중...';

    count++;

    if (count >= maxCount) {
      clearInterval(roulette);

      const selectedItem = filteredItems[Math.floor(Math.random() * filteredItems.length)];

      document.getElementById('resultEmoji').innerText = selectedItem.emoji;
      document.getElementById('resultCategory').innerText = selectedItem.category;
      document.getElementById('resultTitle').innerText = selectedItem.name;
      document.getElementById('resultDesc').innerText = getDescription(selectedItem);

      updateMapLink(selectedItem);
      addHistory(selectedItem);

      button.disabled = false;
      button.innerText = '추천받기';
    }
  }, 70);
}

function getDescription(item) {
  const descriptions = [
    `${item.name} 어때요? 오늘 상황에 잘 맞는 선택이에요.`,
    `고민 끝! 오늘은 ${item.name} 추천합니다.`,
    `${item.category} 쪽으로 생각 중이라면 ${item.name}이 좋아요.`,
    `오늘은 부담 없이 ${item.name} 해보는 것도 괜찮아요.`
  ];

  return descriptions[Math.floor(Math.random() * descriptions.length)];
}

function updateMapLink(item) {
  const mapLink = document.getElementById('mapLink');

  if (!data[currentMode].map) {
    mapLink.style.display = 'none';
    return;
  }

  const keyword = encodeURIComponent(item.name + ' 맛집');
  mapLink.href = `https://map.naver.com/p/search/${keyword}`;
  mapLink.style.display = 'inline-block';
}

function addHistory(item) {
  const now = new Date();

  const savedItem = {
    mode: data[currentMode].title,
    name: item.name,
    category: item.category,
    emoji: item.emoji,
    mood: document.getElementById('mood').value,
    date: now.toISOString().slice(0, 10),
    time: now.toLocaleTimeString('ko-KR', {
      hour: '2-digit',
      minute: '2-digit'
    })
  };

  history.unshift(savedItem);

  if (history.length > 10) {
    history.pop();
  }

  const savedHistory = JSON.parse(localStorage.getItem('todayWhatHistory')) || [];
  savedHistory.unshift(savedItem);
  localStorage.setItem('todayWhatHistory', JSON.stringify(savedHistory));

  renderHistory();
}

function renderHistory() {
  const historyList = document.getElementById('historyList');
  historyList.innerHTML = '';

  history.forEach(item => {
    const div = document.createElement('div');
    div.className = 'history-item';
    div.innerText = `${item.emoji} ${item.name} · ${item.mode}`;
    historyList.appendChild(div);
  });
}

renderCategories();
renderMoods();
resetResult();
</script>

</body>
</html>