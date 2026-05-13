<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="UTF-8">
<title>오늘 뭐 하지? 기록</title>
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
  font-size: 32px;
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

.top-menu {
  display: flex;
  gap: 10px;
  margin-bottom: 20px;
}

.btn {
  display: inline-block;
  border: none;
  padding: 12px 16px;
  border-radius: 12px;
  background: #222;
  color: white;
  text-decoration: none;
  font-weight: bold;
  cursor: pointer;
}

.delete-btn {
  background: #ff4d4f;
}

.date-title {
  font-size: 20px;
  font-weight: bold;
  margin: 26px 0 12px;
}

.history-item {
  background: #f8f9fc;
  border: 1px solid #eceef5;
  border-radius: 16px;
  padding: 16px;
  margin-bottom: 10px;
}

.history-main {
  font-size: 18px;
  font-weight: bold;
  margin-bottom: 6px;
}

.history-sub {
  color: #666;
  font-size: 14px;
  line-height: 1.6;
}

.notice {
  text-align: center;
  color: #888;
  padding: 40px 0;
}

.filter-box {
  margin-bottom: 18px;
}

input[type="date"] {
  width: 100%;
  padding: 13px;
  border-radius: 12px;
  border: 1px solid #ddd;
  font-size: 15px;
}

.memo-input {
  width: 100%;
  margin-top: 12px;
  padding: 12px;
  min-height: 70px;
  border: 1px solid #ddd;
  border-radius: 12px;
  resize: vertical;
  font-size: 14px;
}
.memo-view {
  margin-top: 12px;
  padding: 14px;
  background: #fff7e6;
  border: 1px solid #f1dfbd;
  border-radius: 12px;
  line-height: 1.6;
  color: #444;
}

.memo-btn {
  margin-top: 8px;
  padding: 9px 14px;
  border: none;
  border-radius: 10px;
  background: #ff8a00;
  color: white;
  font-weight: bold;
  cursor: pointer;
}

.memo-edit-btn {
  margin-top: 8px;
  padding: 9px 14px;
  border: none;
  border-radius: 10px;
  background: #222;
  color: white;
  font-weight: bold;
  cursor: pointer;
}

</style>
</head>

<body>
<div class="container">

  <div class="header">
    <h1>📅 오늘 뭐 하지? 기록</h1>
    <p>날짜별로 추천받은 내용과 선택 조건을 확인할 수 있어요.</p>
  </div>

  <div class="top-menu">
    <a href="index.php" class="btn">← 추천 화면으로</a>
    <button class="btn delete-btn" onclick="clearHistory()">전체 기록 삭제</button>
  </div>

  <div class="card">
    <div class="filter-box">
      <input type="date" id="dateFilter" onchange="renderHistory()">
    </div>

    <div id="historyArea"></div>
  </div>

</div>

<script>
function getHistory() {
  return JSON.parse(localStorage.getItem('todayWhatHistory')) || [];
}

function renderHistory() {
  const historyArea = document.getElementById('historyArea');
  const selectedDate = document.getElementById('dateFilter').value;

  let history = getHistory();

  if (selectedDate) {
    history = history.filter(item => item.date === selectedDate);
  }

  historyArea.innerHTML = '';

  if (history.length === 0) {
    historyArea.innerHTML = '<div class="notice">저장된 추천 기록이 없습니다.</div>';
    return;
  }

  const grouped = {};

  history.forEach(item => {
    if (!grouped[item.date]) {
      grouped[item.date] = [];
    }
    grouped[item.date].push(item);
  });

  Object.keys(grouped).forEach(date => {
    const title = document.createElement('div');
    title.className = 'date-title';
    title.innerText = date;
    historyArea.appendChild(title);

    grouped[date].forEach(item => {
    const div = document.createElement('div');
    div.className = 'history-item';

    const itemKey = `${item.date}_${item.time}_${item.name}`;
    const savedMemo = localStorage.getItem('memo_' + itemKey) || '';

    div.innerHTML = `
  <div class="history-main">${item.emoji} ${item.name}</div>
  <div class="history-sub">
    구분: ${item.mode}<br>
    카테고리: ${item.category}<br>
    선택 상태: ${item.mood}<br>
    시간: ${item.time}
  </div>

  <div id="memoArea_${itemKey}">
    ${
      savedMemo
        ? `
          <div class="memo-view">${savedMemo}</div>
          <button class="memo-edit-btn" onclick="editMemo('${itemKey}')">
            메모 수정
          </button>
        `
        : `
          <textarea
            class="memo-input"
            id="memo_${itemKey}"
            placeholder="이 추천에 대한 메모를 남겨보세요."
          ></textarea>

          <button class="memo-btn" onclick="saveMemo('${itemKey}')">
            메모 저장
          </button>
        `
    }
  </div>
`;

    historyArea.appendChild(div);
    });
  });
}
function saveMemo(key) {
  const memoInput = document.getElementById('memo_' + key);
  const memoValue = memoInput.value;

  if (!memoValue.trim()) {
    return;
  }

  localStorage.setItem('memo_' + key, memoValue);

  const memoArea = document.getElementById('memoArea_' + key);

  memoArea.innerHTML = `
    <div class="memo-view">${memoValue}</div>
    <button class="memo-edit-btn" onclick="editMemo('${key}')">
      메모 수정
    </button>
  `;
}

function editMemo(key) {
  const savedMemo = localStorage.getItem('memo_' + key) || '';
  const memoArea = document.getElementById('memoArea_' + key);

  memoArea.innerHTML = `
    <textarea
      class="memo-input"
      id="memo_${key}"
    >${savedMemo}</textarea>

    <button class="memo-btn" onclick="saveMemo('${key}')">
      메모 저장
    </button>
  `;
}
function clearHistory() {
  if (confirm('전체 기록을 삭제할까요?')) {
    localStorage.removeItem('todayWhatHistory');
    renderHistory();
  }
}

function setTodayDate() {
  const today = new Date();
  const yyyy = today.getFullYear();
  const mm = String(today.getMonth() + 1).padStart(2, '0');
  const dd = String(today.getDate()).padStart(2, '0');

  const todayString = `${yyyy}-${mm}-${dd}`;

  document.getElementById('dateFilter').value = todayString;
}

function openCalendarOnClick() {
  const dateInput = document.getElementById('dateFilter');

  dateInput.addEventListener('click', function() {
    if (this.showPicker) {
      this.showPicker();
    }
  });
}
setTodayDate();
openCalendarOnClick();
renderHistory();
</script>

</body>
</html>