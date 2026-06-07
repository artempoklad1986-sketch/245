<?php
$config = [
    'api_url' => '/api/',
    'api_key' => '12345',
    'version' => '3.0',
    'app_name' => 'ПРИНТСС медиа Pro',
    'app_sub'  => 'Фотокопицентр &amp; Типография',
];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $config['app_name'] ?> — <?= $config['app_sub'] ?></title>
<link rel="stylesheet" href="/styles.css">
<script>
const API_URL = '<?= $config['api_url'] ?>';
const API_KEY = '<?= $config['api_key'] ?>';
const apiHeaders = { 'Content-Type': 'application/json', 'X-Api-Key': API_KEY };
</script>
</head>
<body>

<!-- ══ УВЕДОМЛЕНИЯ ══════════════════════════════════════════ -->
<div id="notifStack" class="notif-stack"></div>

<!-- ══ ПЕЧАТЬ ═══════════════════════════════════════════════ -->
<div id="printArea" style="display:none"></div>
<input type="file" id="importFile" style="display:none" accept=".json" onchange="loadImportFile(event)">

<!-- ══ ШАПКА ════════════════════════════════════════════════ -->
<header class="app-header">
  <div class="header-left">
    <div class="app-logo">
      <span class="logo-icon">🖨️</span>
      <div>
        <div class="logo-title"><?= $config['app_name'] ?></div>
        <div class="logo-sub"><?= $config['app_sub'] ?></div>
      </div>
    </div>
  </div>
  <div class="header-center">
    <div class="clock-widget">
      <div id="clockTime" class="clock-time">00:00:00</div>
      <div id="clockDate" class="clock-date">—</div>
    </div>
  </div>
  <div class="header-right">
    <div class="sync-indicator">
      <span id="syncDot" class="sync-dot"></span>
      <span id="syncText" class="sync-text">Загрузка...</span>
    </div>
    <div id="dbSizeInfo" class="db-size-info"></div>
  </div>
</header>

<!-- ══ ОБЁРТКА ══════════════════════════════════════════════ -->
<div class="app-wrapper">

<!-- ══ САЙДБАР ══════════════════════════════════════════════ -->
<nav class="sidebar">
  <div class="nav-section">
    <div class="nav-section-label">Главное</div>
    <button class="nav-btn active" id="nav-dashboard" onclick="showPage('dashboard',this)">
      📊 Дашборд
    </button>
    <button class="nav-btn" id="nav-orders" onclick="showPage('orders',this)">
      📋 Заказы
      <span id="ordersNavBadge" class="nav-badge" style="display:none">0</span>
    </button>
    <button class="nav-btn" id="nav-finance" onclick="showPage('finance',this)">
      💰 Финансы
    </button>
    <button class="nav-btn" id="nav-accounting" onclick="showPage('accounting',this)">
      📊 Бухгалтерия
    </button>
    <button class="nav-btn" id="nav-stats" onclick="showPage('stats',this)">
      📈 Статистика
    </button>
  </div>
  <div class="nav-section">
    <div class="nav-section-label">Управление</div>
    <button class="nav-btn" id="nav-clients" onclick="showPage('clients',this)">
      👥 Клиенты
    </button>
    <button class="nav-btn" id="nav-warehouse" onclick="showPage('warehouse',this)">
      📦 Склад
      <span id="warehouseLowBadge" class="nav-badge" style="display:none">!</span>
    </button>
    <button class="nav-btn" id="nav-notes" onclick="showPage('notes',this)">
      📝 Заметки
      <span id="notesNavBadge" class="nav-badge" style="display:none">!</span>
    </button>
    <button class="nav-btn" id="nav-calendar" onclick="showPage('calendar',this)">
      📅 Календарь
    </button>
  </div>
  <div class="nav-section">
    <div class="nav-section-label">Система</div>
    <button class="nav-btn" id="nav-settings" onclick="showPage('settings',this)">
      ⚙️ Настройки
    </button>
  </div>
  <div id="modules-sidebar-section" class="nav-section">
    <div class="nav-section-label">Модули</div>
  </div>

  <!-- Быстрые действия -->
  <div class="sidebar-actions">
    <button class="btn-primary w-full" onclick="openModal('orderModal')">+ Внести заказ</button>
    <div class="sidebar-fin-btns">
      <button class="btn-income" onclick="openModal('incomeModal')">+ Доход</button>
      <button class="btn-expense" onclick="openModal('expenseModal')">− Расход</button>
    </div>
  </div>
</nav>

<!-- ══ КОНТЕНТ ═══════════════════════════════════════════════ -->
<main id="mainContent" class="main-content">

<!-- ════════════════════════════════════════════════════════
     ДАШБОРД
════════════════════════════════════════════════════════ -->
<div id="page-dashboard" class="page active">
  <div class="page-header">
    <div>
      <h1 class="page-title">Дашборд</h1>
      <p class="page-sub">Обзор бизнеса и ИИ-ассистент Валера</p>
    </div>
    <button class="btn-outline" onclick="Sync.loadAll()">↻ Обновить</button>
  </div>

  <!-- Панель уведомлений -->
  <div id="dashNotifPanel" class="dash-notif-panel" style="display:none">
    <div class="dash-notif-header">
      <span>🔔 Уведомления</span>
      <button class="btn-xs" onclick="clearDashNotifs()">Очистить</button>
    </div>
    <div id="dashNotifList" class="dash-notif-list"></div>
  </div>

  <!-- KPI -->
  <div class="kpi-grid">
    <div class="kpi-card">
      <div class="kpi-icon">📋</div>
      <div class="kpi-body">
        <div class="kpi-label">Заказы сегодня</div>
        <div class="kpi-value" id="kpiOrdersToday">—</div>
        <div class="kpi-sub" id="kpiOrdersTodaySub">за сутки</div>
      </div>
    </div>
    <div class="kpi-card">
      <div class="kpi-icon">💰</div>
      <div class="kpi-body">
        <div class="kpi-label">Доходы (месяц)</div>
        <div class="kpi-value" id="kpiIncomeMonth">—</div>
        <div class="kpi-sub" id="kpiIncomeToday">сегодня: —</div>
      </div>
    </div>
    <div class="kpi-card">
      <div class="kpi-icon">📤</div>
      <div class="kpi-body">
        <div class="kpi-label">Расходы (месяц)</div>
        <div class="kpi-value" id="kpiExpenseMonth">—</div>
        <div class="kpi-sub" id="kpiExpenseToday">сегодня: —</div>
      </div>
    </div>
    <div class="kpi-card">
      <div class="kpi-icon">📈</div>
      <div class="kpi-body">
        <div class="kpi-label">Прибыль (месяц)</div>
        <div class="kpi-value" id="kpiProfitMonth">—</div>
        <div class="kpi-sub" id="kpiProfitStatus">расчёт...</div>
      </div>
    </div>
  </div>

  <div class="dash-grid">
    <!-- Последние заказы -->
    <div class="card">
      <div class="card-header">
        <span class="card-title">Последние заказы</span>
        <button class="btn-xs" onclick="showPage('orders',document.getElementById('nav-orders'))">Все →</button>
      </div>
      <div id="dashRecentOrders"><div class="empty-state"><span>📋</span><p>Загрузка...</p></div></div>
    </div>

    <!-- Финансы сегодня -->
    <div class="card">
      <div class="card-header">
        <span class="card-title">💵 Финансы сегодня</span>
        <div class="card-actions">
          <button class="btn-income-sm" onclick="openModal('incomeModal')">+ Доход</button>
          <button class="btn-expense-sm" onclick="openModal('expenseModal')">− Расход</button>
        </div>
      </div>
      <div class="today-finance-grid">
        <div class="tf-item income"><div class="tf-label">Доходы</div><div class="tf-val" id="dashTodayIncome">—</div></div>
        <div class="tf-item expense"><div class="tf-label">Расходы</div><div class="tf-val" id="dashTodayExpense">—</div></div>
        <div class="tf-item profit"><div class="tf-label">Прибыль</div><div class="tf-val" id="dashTodayProfit">—</div></div>
      </div>
      <div class="progress-bar-wrap">
        <div class="progress-bar-track"><div id="dashTodayBar" class="progress-bar-fill" style="width:0%"></div></div>
        <span id="dashTodayRatio" class="progress-ratio">—</span>
      </div>
      <div class="card-sub-title">Последние операции</div>
      <div id="dashRecentFinance">Загрузка...</div>
    </div>
  </div>

  <!-- Статистика и графики -->
  <div class="dash-grid-3">
    <div class="card card-full">
      <div class="card-header"><span class="card-title">📊 Статистика за сегодня</span></div>
      <div class="dash-stats-row">
        <div class="dash-stat"><div class="ds-label">Операций</div><div class="ds-val" id="dashTodayOpsCount">—</div></div>
        <div class="dash-stat"><div class="ds-label">Заказов</div><div class="ds-val" id="dashTodayOrdersCount">—</div></div>
        <div class="dash-stat"><div class="ds-label">Ср. чек</div><div class="ds-val" id="dashTodayAvgCheck">—</div></div>
        <div class="dash-stat emoji-stat">
          <div class="ds-emoji" id="dashDayEmoji">😐</div>
          <div class="ds-label" id="dashDayLabel">—</div>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-header"><span class="card-title">📅 <span id="dashTodayDate">—</span></span></div>
      <div class="card-header" style="margin-top:8px">
        <span class="card-title">Доходы по часам</span>
      </div>
      <div id="dashHourlyChart" class="hourly-chart">Загрузка...</div>
      <div class="hourly-labels">
        <span>00:00</span><span>06:00</span><span>12:00</span><span>18:00</span><span>23:00</span>
      </div>
    </div>

    <div class="card">
      <div class="card-header"><span class="card-title">🏆 Топ доходов сегодня</span></div>
      <div id="dashTopIncome">Загрузка...</div>
    </div>
  </div>

  <!-- Новые события -->
  <div class="dash-grid" style="margin-top:16px">
    <div class="card">
      <div class="card-header">
        <span class="card-title">📬 Новые события</span>
        <span id="dashEventsCount" class="nav-badge" style="display:none">0</span>
      </div>
      <div id="dashNewEvents" class="dash-events-list">
        <div class="empty-state"><span>📬</span><p>Новых событий нет</p></div>
      </div>
    </div>

    <div class="card">
      <div class="card-header">
        <span class="card-title">⚠️ Критические заказы</span>
        <span id="dashCriticalCount" class="nav-badge danger-badge" style="display:none">0</span>
      </div>
      <div id="dashCriticalOrders" class="dash-critical-list">
        <div class="empty-state"><span>✅</span><p>Просроченных нет</p></div>
      </div>
    </div>
  </div>

  <!-- AI Ассистент -->
  <div class="card" style="margin-top:16px">
    <div class="card-header">
      <span class="card-title">🤖 ИИ-ассистент Валера (DeepSeek)</span>
      <span class="badge-ai">DeepSeek AI</span>
    </div>
    <div class="chat-intro">
      <div class="chat-intro-icon">🤖</div>
      <div>
        <strong>Валера — Ваш эксперт по типографии</strong><br>
        <span class="text-muted">Знает всё о печати, экономике, ценообразовании, форматах</span>
      </div>
    </div>
    <div class="quick-questions">
      <button class="quick-q" onclick="sendQuickChat('Какие стандартные форматы баннеров?')">📐 Форматы баннеров</button>
      <button class="quick-q" onclick="sendQuickChat('Помоги рассчитать цену на печать баннера 3х6м')">💰 Расчёт цены</button>
      <button class="quick-q" onclick="sendQuickChat('Проанализируй мои финансы и дай советы')">📊 Анализ финансов</button>
      <button class="quick-q" onclick="sendQuickChat('Как увеличить выручку фотокопицентра?')">🚀 Рост бизнеса</button>
      <button class="quick-q" onclick="sendQuickChat('Какие форматы фото популярны для печати?')">🖼️ Фото форматы</button>
      <button class="quick-q" onclick="sendQuickChat('Расскажи анекдот про типографию')">😄 Развлечь меня</button>
    </div>
    <div id="chatMessages" class="chat-messages"></div>
    <div class="chat-input-row">
      <textarea id="chatInput" class="chat-input" placeholder="Спросите Валеру..." rows="1"
        onkeydown="if(event.key==='Enter'&&!event.shiftKey){event.preventDefault();sendChatMessage();}"
        oninput="autoResizeTextarea(this)"></textarea>
      <button class="btn-primary" onclick="sendChatMessage()">➤</button>
    </div>
  </div>
</div>

<!-- ════════════════════════════════════════════════════════
     ЗАКАЗЫ
════════════════════════════════════════════════════════ -->
<div id="page-orders" class="page">
  <div class="page-header">
    <div>
      <h1 class="page-title">Заказы</h1>
      <p class="page-sub">Канбан-доска · перетаскивай карточки между колонками</p>
    </div>
    <button class="btn-primary" onclick="openModal('orderModal')">+ Новый заказ</button>
  </div>

  <div class="orders-toolbar">
    <input type="text" id="orderSearch" class="search-input" placeholder="🔍 Поиск заказа..." oninput="renderKanban()">
    <select id="orderServiceFilter" class="filter-select" onchange="renderKanban()">
      <option value="">Все услуги</option>
      <option value="photo">📸 Фото</option>
      <option value="copy">🖨️ Копи</option>
      <option value="banner">🏳️ Баннер</option>
      <option value="design">🎨 Дизайн</option>
      <option value="business">💼 Бизнес</option>
      <option value="wide">🖼️ Широкий</option>
      <option value="promo">🎁 Сувенирка</option>
      <option value="other">⚙️ Прочее</option>
    </select>
    <div class="kb-total-wrap">💰 <span id="kbTotalSum">0 ₽</span></div>
  </div>

  <div class="kanban-board">
    <?php
    $cols = [
      'new'    => ['🆕','Новые',    'new'],
      'work'   => ['⚙️','В работе', 'work'],
      'ready'  => ['✅','Готовы',   'ready'],
      'done'   => ['📦','Выданы',   'done'],
      'cancel' => ['❌','Отменены', 'cancel'],
    ];
    foreach ($cols as $status => [$icon, $label, $cls]):
    ?>
    <div class="kb-column kb-<?= $cls ?>"
         ondragover="event.preventDefault();highlightDrop(this)"
         ondragleave="unhighlightDrop(this)"
         ondrop="dropCard(event,'<?= $status ?>')">
      <div class="kb-col-header">
        <span class="kb-col-icon"><?= $icon ?></span>
        <span class="kb-col-title"><?= $label ?></span>
        <span class="kb-badge" id="kbBadge_<?= $status ?>">0</span>
        <?php if ($status === 'new'): ?>
        <button class="kb-add-btn" onclick="openModal('orderModal')">+</button>
        <?php endif ?>
      </div>
      <div class="kb-cards" id="kbCol_<?= $status ?>"></div>
    </div>
    <?php endforeach ?>
  </div>
</div>

<!-- ════════════════════════════════════════════════════════
     ФИНАНСЫ
════════════════════════════════════════════════════════ -->
<div id="page-finance" class="page">
  <div class="page-header">
    <div>
      <h1 class="page-title">Доходы и Расходы</h1>
      <p class="page-sub">Журнал финансовых операций</p>
    </div>
    <div class="btn-group">
      <button class="btn-income" onclick="openModal('incomeModal')">+ Доход</button>
      <button class="btn-expense" onclick="openModal('expenseModal')">− Расход</button>
    </div>
  </div>

  <div class="finance-kpi-row">
    <div class="fin-kpi income"><div class="fin-kpi-label">ДОХОДЫ (МЕСЯЦ)</div><div class="fin-kpi-val" id="finIncomeTotal">—</div></div>
    <div class="fin-kpi expense"><div class="fin-kpi-label">РАСХОДЫ (МЕСЯЦ)</div><div class="fin-kpi-val" id="finExpenseTotal">—</div></div>
    <div class="fin-kpi profit"><div class="fin-kpi-label">ПРИБЫЛЬ (МЕСЯЦ)</div><div class="fin-kpi-val" id="finProfitTotal">—</div></div>
  </div>

  <div class="table-toolbar">
    <input type="text" id="finSearch" class="search-input" placeholder="🔍 Поиск..." oninput="renderFinanceTable()">
    <select id="finTypeFilter" class="filter-select" onchange="renderFinanceTable()">
      <option value="">Всё</option>
      <option value="income">Доходы</option>
      <option value="expense">Расходы</option>
    </select>
    <input type="month" id="finMonthFilter" class="filter-input" onchange="renderFinanceTable()">
  </div>

  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr><th>Дата</th><th>Тип</th><th>Категория</th><th>Описание</th><th>Сумма</th><th>Метод</th><th>Удалить</th></tr>
      </thead>
      <tbody id="financeTableBody">
        <tr><td colspan="7" class="table-empty"><div class="empty-state"><span>💰</span><p>Загрузка операций...</p></div></td></tr>
      </tbody>
    </table>
  </div>
</div>

<!-- ════════════════════════════════════════════════════════
     СТАТИСТИКА
════════════════════════════════════════════════════════ -->
<div id="page-stats" class="page">
  <div class="page-header">
    <div>
      <h1 class="page-title">Статистика</h1>
      <p class="page-sub">Аналитика продаж и услуг</p>
    </div>
    <select id="statsPeriod" class="filter-select" onchange="renderStats()">
      <option value="month">Этот месяц</option>
      <option value="week">Эта неделя</option>
      <option value="all">За всё время</option>
    </select>
  </div>

  <div class="kpi-grid">
    <div class="kpi-card"><div class="kpi-icon">📋</div><div class="kpi-body"><div class="kpi-label">Всего заказов</div><div class="kpi-value" id="statTotalOrders">—</div></div></div>
    <div class="kpi-card"><div class="kpi-icon">✅</div><div class="kpi-body"><div class="kpi-label">Выполнено</div><div class="kpi-value" id="statDoneOrders">—</div></div></div>
    <div class="kpi-card"><div class="kpi-icon">👥</div><div class="kpi-body"><div class="kpi-label">Клиентов</div><div class="kpi-value" id="statClients">—</div></div></div>
    <div class="kpi-card"><div class="kpi-icon">⚡</div><div class="kpi-body"><div class="kpi-label">Средний чек</div><div class="kpi-value" id="statAvgCheck">—</div></div></div>
  </div>

  <div class="dash-grid">
    <div class="card"><div class="card-header"><span class="card-title">По видам услуг</span></div><div id="statsByService"></div></div>
    <div class="card"><div class="card-header"><span class="card-title">По категориям</span></div><div id="statsByCategory"></div></div>
  </div>
  <div class="card" style="margin-top:16px">
    <div class="card-header"><span class="card-title">Популярные услуги</span></div>
    <div id="statsServiceBars"></div>
  </div>
</div>

<!-- ════════════════════════════════════════════════════════
     БУХГАЛТЕРИЯ
════════════════════════════════════════════════════════ -->
<div id="page-accounting" class="page">
  <div class="page-header">
    <div>
      <h1 class="page-title">Финансовый учёт</h1>
      <p class="page-sub">Детальная бухгалтерия и отчёты</p>
    </div>
    <button class="btn-outline" onclick="window.print()">🖨️ Распечатать</button>
  </div>

  <div class="card">
    <div class="card-header"><span class="card-title">Сводный отчёт по месяцам</span></div>
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th>Месяц</th><th>Доходы</th><th>Расходы</th><th>Прибыль</th><th>Заказов</th><th>Маржа</th></tr></thead>
        <tbody id="accountingTable">
          <tr><td colspan="6" class="table-empty"><div class="empty-state"><span>📊</span><p>Загрузка...</p></div></td></tr>
        </tbody>
      </table>
    </div>
  </div>

  <div class="dash-grid" style="margin-top:16px">
    <div class="card"><div class="card-header"><span class="card-title">Расходы по категориям</span></div><div id="expenseByCategory"></div></div>
    <div class="card"><div class="card-header"><span class="card-title">Доходы по категориям</span></div><div id="incomeByCategory"></div></div>
  </div>
</div>

<!-- ════════════════════════════════════════════════════════
     КЛИЕНТЫ
════════════════════════════════════════════════════════ -->
<div id="page-clients" class="page">
  <div class="page-header">
    <div>
      <h1 class="page-title">База клиентов</h1>
      <p class="page-sub">CRM — управление клиентами</p>
    </div>
    <button class="btn-primary" onclick="openModal('clientModal')">+ Добавить клиента</button>
  </div>
  <div class="table-toolbar">
    <input type="text" id="clientSearch" class="search-input" placeholder="🔍 Поиск клиента..." oninput="renderClients()">
  </div>
  <div id="clientsGrid" class="clients-grid">
    <div class="empty-state"><span>👥</span><p>Загрузка...</p></div>
  </div>
</div>

<!-- ════════════════════════════════════════════════════════
     ЗАМЕТКИ
════════════════════════════════════════════════════════ -->
<div id="page-notes" class="page">
  <div class="page-header">
    <div>
      <h1 class="page-title">📝 Заметки смены</h1>
      <p class="page-sub">Важные пометки для следующей смены</p>
    </div>
    <button class="btn-primary" onclick="openModal('noteModal')">+ Новая заметка</button>
  </div>
  <div id="notesGrid" class="notes-grid">
    <div class="empty-state"><span>📝</span><p>Загрузка...</p></div>
  </div>
</div>

<!-- ════════════════════════════════════════════════════════
     СКЛАД
════════════════════════════════════════════════════════ -->
<div id="page-warehouse" class="page">
  <div class="page-header">
    <div>
      <h1 class="page-title">📦 Склад материалов</h1>
      <p class="page-sub">Остатки бумаги, чернил, расходников</p>
    </div>
    <div class="btn-group">
      <button class="btn-outline" onclick="showWarehouseMovements()">📋 История</button>
      <button class="btn-primary" onclick="openModal('warehouseAddModal')">+ Добавить</button>
    </div>
  </div>

  <div class="kpi-grid">
    <div class="kpi-card"><div class="kpi-icon">📦</div><div class="kpi-body"><div class="kpi-label">Всего позиций</div><div class="kpi-value" id="wh_total">—</div></div></div>
    <div class="kpi-card"><div class="kpi-icon">⚠️</div><div class="kpi-body"><div class="kpi-label">Заканчивается</div><div class="kpi-value" id="wh_low">—</div></div></div>
    <div class="kpi-card"><div class="kpi-icon">✅</div><div class="kpi-body"><div class="kpi-label">В норме</div><div class="kpi-value" id="wh_ok">—</div></div></div>
    <div class="kpi-card"><div class="kpi-icon">💰</div><div class="kpi-body"><div class="kpi-label">Сумма склада</div><div class="kpi-value" id="wh_sum">—</div></div></div>
  </div>

  <div class="table-toolbar">
    <input type="text" id="whSearch" class="search-input" placeholder="🔍 Поиск..." oninput="renderWarehouse()">
    <select id="whCatFilter" class="filter-select" onchange="renderWarehouse()">
      <option value="">Все категории</option>
      <option>Бумага</option>
      <option>Чернила / Тонер</option>
      <option>Баннерные материалы</option>
      <option>Плёнки и самоклейка</option>
      <option>Переплётные материалы</option>
      <option>Химия и обслуживание</option>
      <option>Прочее</option>
    </select>
    <select id="whStatusFilter" class="filter-select" onchange="renderWarehouse()">
      <option value="">Все остатки</option>
      <option value="low">Заканчивается</option>
      <option value="ok">В норме</option>
    </select>
  </div>

  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th>Наименование</th><th>Категория</th><th>Остаток</th><th>Мин.</th><th>Статус</th><th>Цена</th><th>Сумма</th><th>Действия</th></tr></thead>
      <tbody id="warehouseTableBody">
        <tr><td colspan="8" class="table-empty"><div class="empty-state"><span>📦</span><p>Загрузка...</p></div></td></tr>
      </tbody>
    </table>
  </div>
</div>

<!-- ════════════════════════════════════════════════════════
     КАЛЕНДАРЬ
════════════════════════════════════════════════════════ -->
<div id="page-calendar" class="page">
  <div class="page-header">
    <div>
      <h1 class="page-title">📅 Календарь производства</h1>
      <p class="page-sub">Дедлайны заказов и задачи</p>
    </div>
    <div class="btn-group">
      <button class="btn-outline" onclick="calPrevMonth()">← Назад</button>
      <span id="calMonthLabel" class="month-label">—</span>
      <button class="btn-outline" onclick="calNextMonth()">Вперёд →</button>
      <button class="btn-primary" onclick="openModal('calEventModal')">+ Задача</button>
    </div>
  </div>
  <div id="calendarGrid" class="calendar-grid"></div>
</div>

<!-- ════════════════════════════════════════════════════════
     НАСТРОЙКИ — ПОЛНЫЕ
════════════════════════════════════════════════════════ -->
<div id="page-settings" class="page">
  <div class="page-header">
    <div>
      <h1 class="page-title">⚙️ Настройки</h1>
      <p class="page-sub">Реквизиты, интеграции, подписи, ключи</p>
    </div>
    <button class="btn-primary" onclick="saveSettings()">💾 Сохранить всё</button>
  </div>

  <div class="settings-grid">

    <!-- ── Реквизиты компании ───────────────────────────── -->
    <div class="card settings-card">
      <div class="card-header"><span class="card-title">🏢 Реквизиты компании</span></div>
      <div class="form-grid">
        <div class="form-group"><label>Название</label><input type="text" id="setCompany" class="form-input" placeholder="ООО Типография"></div>
        <div class="form-group"><label>ИНН</label><input type="text" id="setInn" class="form-input" placeholder="1234567890"></div>
        <div class="form-group"><label>ОГРН</label><input type="text" id="setOgrn" class="form-input"></div>
        <div class="form-group"><label>КПП</label><input type="text" id="setKpp" class="form-input"></div>
        <div class="form-group form-col-2"><label>Адрес</label><input type="text" id="setAddress" class="form-input" placeholder="г. Москва, ул. Печатников, 1"></div>
        <div class="form-group"><label>Телефон</label><input type="text" id="setPhone" class="form-input" placeholder="+7 (999) 000-00-00"></div>
        <div class="form-group"><label>Email</label><input type="email" id="setEmail" class="form-input"></div>
        <div class="form-group"><label>Сайт</label><input type="text" id="setWebsite" class="form-input"></div>
      </div>
    </div>

    <!-- ── Банковские реквизиты ────────────────────────── -->
    <div class="card settings-card">
      <div class="card-header"><span class="card-title">🏦 Банковские реквизиты</span></div>
      <div class="form-grid">
        <div class="form-group form-col-2"><label>Расчётный счёт</label><input type="text" id="setBankAcc" class="form-input" placeholder="40702810000000000000"></div>
        <div class="form-group"><label>БИК</label><input type="text" id="setBik" class="form-input"></div>
        <div class="form-group"><label>Банк</label><input type="text" id="setBankName" class="form-input" placeholder="ПАО Сбербанк"></div>
        <div class="form-group form-col-2"><label>Кор. счёт</label><input type="text" id="setKorAcc" class="form-input" placeholder="30101810400000000225"></div>
      </div>
    </div>

    <!-- ── Печать и подписи ────────────────────────────── -->
    <div class="card settings-card">
      <div class="card-header"><span class="card-title">🖊️ Подписи и печать документов</span></div>
      <div class="form-grid">
        <div class="form-group"><label>Шапка чека/квитанции</label><textarea id="setReceiptHeader" class="form-input" rows="2"></textarea></div>
        <div class="form-group"><label>Подвал чека</label><textarea id="setReceiptFooter" class="form-input" rows="2"></textarea></div>
        <div class="form-group"><label>ФИО подписанта</label><input type="text" id="setSignatory" class="form-input" placeholder="Иванов И.И."></div>
        <div class="form-group"><label>Должность</label><input type="text" id="setSignatoryTitle" class="form-input" placeholder="Директор"></div>
        <div class="form-group">
          <label>НДС</label>
          <select id="setVat" class="form-input">
            <option value="">Без НДС</option>
            <option value="20">20%</option>
            <option value="10">10%</option>
          </select>
        </div>
        <div class="form-group">
          <label>Валюта</label>
          <select id="setCurrency" class="form-input">
            <option value="₽">₽ Рубль</option>
            <option value="$">$ Доллар</option>
            <option value="€">€ Евро</option>
          </select>
        </div>
      </div>

      <!-- Загрузка подписи -->
      <div class="upload-section">
        <div class="upload-item">
          <label class="upload-label">📝 Подпись (PNG, прозрачный фон)</label>
          <div class="upload-preview-wrap">
            <img id="signaturePreview" class="upload-preview" style="display:none" alt="Подпись">
            <div id="signaturePlaceholder" class="upload-placeholder">Нет подписи</div>
          </div>
          <input type="file" id="signatureFile" accept="image/*" style="display:none" onchange="uploadStamp('signature',this)">
          <div class="btn-group" style="margin-top:8px">
            <button class="btn-outline btn-sm" onclick="document.getElementById('signatureFile').click()">📤 Загрузить</button>
            <button class="btn-danger btn-sm" onclick="removeStamp('signature')">✕ Удалить</button>
          </div>
        </div>
        <div class="upload-item">
          <label class="upload-label">🔵 Печать/штамп (PNG, прозрачный фон)</label>
          <div class="upload-preview-wrap">
            <img id="stampPreview" class="upload-preview" style="display:none" alt="Печать">
            <div id="stampPlaceholder" class="upload-placeholder">Нет печати</div>
          </div>
          <input type="file" id="stampFile" accept="image/*" style="display:none" onchange="uploadStamp('stamp',this)">
          <div class="btn-group" style="margin-top:8px">
            <button class="btn-outline btn-sm" onclick="document.getElementById('stampFile').click()">📤 Загрузить</button>
            <button class="btn-danger btn-sm" onclick="removeStamp('stamp')">✕ Удалить</button>
          </div>
        </div>
        <div class="upload-item">
          <label class="upload-label">🏢 Логотип (PNG/JPG)</label>
          <div class="upload-preview-wrap">
            <img id="logoPreview" class="upload-preview" style="display:none" alt="Логотип">
            <div id="logoPlaceholder" class="upload-placeholder">Нет логотипа</div>
          </div>
          <input type="file" id="logoFile" accept="image/*" style="display:none" onchange="uploadStamp('logo',this)">
          <div class="btn-group" style="margin-top:8px">
            <button class="btn-outline btn-sm" onclick="document.getElementById('logoFile').click()">📤 Загрузить</button>
            <button class="btn-danger btn-sm" onclick="removeStamp('logo')">✕ Удалить</button>
          </div>
        </div>
      </div>
    </div>

    <!-- ── DeepSeek AI ─────────────────────────────────── -->
    <div class="card settings-card">
      <div class="card-header"><span class="card-title">🤖 DeepSeek AI</span><span class="badge-ai">AI</span></div>
      <div class="form-grid">
        <div class="form-group form-col-2">
          <label>API ключ <span class="label-hint">🔐 Хранится только на сервере</span></label>
          <input type="password" id="setApiKey" class="form-input" placeholder="sk-...">
        </div>
        <div class="form-group">
          <label>Модель</label>
          <select id="setApiModel" class="form-input">
            <option value="deepseek-chat">deepseek-chat</option>
            <option value="deepseek-reasoner">deepseek-reasoner</option>
          </select>
        </div>
        <div class="form-group form-action">
          <button class="btn-outline btn-sm" onclick="testApiKey()">🧪 Проверить ключ</button>
        </div>
      </div>
    </div>

    <!-- ── Telegram ────────────────────────────────────── -->
    <div class="card settings-card">
      <div class="card-header">
        <span class="card-title">📱 Telegram уведомления</span>
        <label class="toggle-switch">
          <input type="checkbox" id="setTgEnabled" onchange="toggleIntegration('tg',this.checked)">
          <span class="toggle-slider"></span>
        </label>
      </div>
      <div class="form-grid">
        <div class="form-group form-col-2">
          <label>Bot Token</label>
          <input type="text" id="setTgToken" class="form-input" placeholder="1234567890:AAF...">
        </div>
        <div class="form-group">
          <label>Chat ID директора</label>
          <input type="text" id="setTgBossId" class="form-input" placeholder="123456789">
        </div>
        <div class="form-group form-action">
          <button class="btn-outline btn-sm" onclick="testTelegram()">📤 Тест уведомление</button>
        </div>
      </div>
      <div class="integration-help">
        <p>Как получить токен: <a href="https://t.me/BotFather" target="_blank">@BotFather</a> → /newbot</p>
        <p>Chat ID: <a href="https://t.me/userinfobot" target="_blank">@userinfobot</a></p>
      </div>
    </div>

    <!-- ── ВКонтакте ───────────────────────────────────── -->
    <div class="card settings-card">
      <div class="card-header">
        <span class="card-title">💙 VK бот</span>
        <label class="toggle-switch">
          <input type="checkbox" id="setVkEnabled" onchange="toggleIntegration('vk',this.checked)">
          <span class="toggle-slider"></span>
        </label>
      </div>
      <div class="form-grid">
        <div class="form-group form-col-2">
          <label>API Token (сообщества)</label>
          <input type="text" id="setVkToken" class="form-input" placeholder="vk1.a.xxx...">
        </div>
        <div class="form-group">
          <label>Webhook URL</label>
          <input type="text" id="setVkWebhookUrl" class="form-input" placeholder="https://...">
        </div>
        <div class="form-group">
          <label>Код подтверждения</label>
          <input type="text" id="setVkConfirmCode" class="form-input" placeholder="abc12345">
        </div>
        <div class="form-group">
          <label>VK API Key</label>
          <input type="text" id="setVkApiKey" class="form-input">
        </div>
      </div>
      <div class="integration-help">
        <p>Вебхук CRM: <code><?= (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? '') ?>/api/webhooks/vk</code></p>
      </div>
    </div>

    <!-- ── МАКс мессенджер ────────────────────────────── -->
    <div class="card settings-card">
      <div class="card-header">
        <span class="card-title">💬 МАКс мессенджер (Артемий)</span>
        <label class="toggle-switch">
          <input type="checkbox" id="setMaxEnabled" onchange="toggleIntegration('max',this.checked)">
          <span class="toggle-slider"></span>
        </label>
      </div>
      <div class="form-grid">
        <div class="form-group form-col-2">
          <label>Webhook URL МАКс</label>
          <input type="text" id="setMaxWebhookUrl" class="form-input" placeholder="https://...">
        </div>
        <div class="form-group">
          <label>API Key</label>
          <input type="text" id="setMaxApiKey" class="form-input">
        </div>
      </div>
      <div class="integration-help">
        <p>Вебхук CRM: <code>/api/webhooks/max</code></p>
      </div>
    </div>

    <!-- ── Сбербанк Эквайринг ──────────────────────────── -->
    <div class="card settings-card">
      <div class="card-header">
        <span class="card-title">🟢 Сбербанк Эквайринг</span>
        <label class="toggle-switch">
          <input type="checkbox" id="setSberEnabled" onchange="toggleIntegration('sber',this.checked)">
          <span class="toggle-slider"></span>
        </label>
      </div>
      <div class="form-grid">
        <div class="form-group">
          <label>Логин (merchant login)</label>
          <input type="text" id="setSberLogin" class="form-input" placeholder="merchant-api">
        </div>
        <div class="form-group">
          <label>Пароль</label>
          <input type="password" id="setSberPassword" class="form-input">
        </div>
        <div class="form-group form-col-2">
          <label>URL возврата при успехе</label>
          <input type="text" id="setSberReturnUrl" class="form-input" placeholder="https://saitt.itmag.site/?payment=success">
        </div>
        <div class="form-group form-col-2">
          <label>URL возврата при ошибке</label>
          <input type="text" id="setSberFailUrl" class="form-input" placeholder="https://saitt.itmag.site/?payment=fail">
        </div>
        <div class="form-group">
          <label>Режим</label>
          <select id="setSberMode" class="form-input">
            <option value="test">Тестовый</option>
            <option value="prod">Боевой</option>
          </select>
        </div>
        <div class="form-group form-action">
          <button class="btn-outline btn-sm" onclick="testPosIntegration('sberbank')">🧪 Тест</button>
        </div>
      </div>
    </div>

    <!-- ── Тинькофф Эквайринг ─────────────────────────── -->
    <div class="card settings-card">
      <div class="card-header">
        <span class="card-title">🟡 Тинькофф / Т-Банк Эквайринг</span>
        <label class="toggle-switch">
          <input type="checkbox" id="setTinkEnabled" onchange="toggleIntegration('tink',this.checked)">
          <span class="toggle-slider"></span>
        </label>
      </div>
      <div class="form-grid">
        <div class="form-group">
          <label>Terminal Key</label>
          <input type="text" id="setTinkTerminalKey" class="form-input" placeholder="TinkoffBankTest">
        </div>
        <div class="form-group">
          <label>Secret Key</label>
          <input type="password" id="setTinkSecretKey" class="form-input">
        </div>
        <div class="form-group form-col-2">
          <label>URL уведомлений (Notification URL)</label>
          <input type="text" id="setTinkNotifyUrl" class="form-input"
            value="<?= (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? '') ?>/api/pos/callback">
        </div>
        <div class="form-group">
          <label>Режим</label>
          <select id="setTinkMode" class="form-input">
            <option value="test">Тестовый</option>
            <option value="prod">Боевой</option>
          </select>
        </div>
        <div class="form-group form-action">
          <button class="btn-outline btn-sm" onclick="testPosIntegration('tinkoff')">🧪 Тест</button>
        </div>
      </div>
    </div>

    <!-- ── Ozon Acquiring ─────────────────────────────── -->
    <div class="card settings-card">
      <div class="card-header">
        <span class="card-title">🔵 Ozon Acquiring</span>
        <label class="toggle-switch">
          <input type="checkbox" id="setOzonEnabled" onchange="toggleIntegration('ozon',this.checked)">
          <span class="toggle-slider"></span>
        </label>
      </div>
      <div class="form-grid">
        <div class="form-group">
          <label>Access Key</label>
          <input type="text" id="setOzonAccessKey" class="form-input">
        </div>
        <div class="form-group">
          <label>Secret Key</label>
          <input type="password" id="setOzonSecretKey" class="form-input">
        </div>
        <div class="form-group form-col-2">
          <label>API URL</label>
          <input type="text" id="setOzonApiUrl" class="form-input" value="https://payapi.ozon.ru">
        </div>
        <div class="form-group">
          <label>Success URL</label>
          <input type="text" id="setOzonSuccessUrl" class="form-input">
        </div>
        <div class="form-group">
          <label>Fail URL</label>
          <input type="text" id="setOzonFailUrl" class="form-input">
        </div>
        <div class="form-group form-col-2">
          <label>Notify URL (для колбэков)</label>
          <input type="text" id="setOzonNotifyUrl" class="form-input"
            value="<?= (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? '') ?>/api/webhooks/ozon_acquiring">
        </div>
        <div class="form-group form-action">
          <button class="btn-outline btn-sm" onclick="testPosIntegration('ozon')">🧪 Тест</button>
        </div>
      </div>
    </div>

    <!-- ── СБП ───────────────────────────────────────────── -->
    <div class="card settings-card">
      <div class="card-header">
        <span class="card-title">⚡ СБП (Система быстрых платежей)</span>
        <label class="toggle-switch">
          <input type="checkbox" id="setSbpEnabled" onchange="toggleIntegration('sbp',this.checked)">
          <span class="toggle-slider"></span>
        </label>
      </div>
      <div class="form-grid">
        <div class="form-group">
          <label>Банк-партнёр СБП</label>
          <select id="setSbpBank" class="form-input">
            <option value="sber">Сбербанк</option>
            <option value="tinkoff">Тинькофф</option>
            <option value="vtb">ВТБ</option>
            <option value="alfa">Альфа-Банк</option>
            <option value="other">Другой</option>
          </select>
        </div>
        <div class="form-group">
          <label>Merchant ID</label>
          <input type="text" id="setSbpMerchantId" class="form-input">
        </div>
        <div class="form-group">
          <label>API Key</label>
          <input type="password" id="setSbpApiKey" class="form-input">
        </div>
        <div class="form-group">
          <label>Статический QR (URL)</label>
          <input type="text" id="setSbpQrUrl" class="form-input" placeholder="https://...">
        </div>
      </div>
    </div>

    <!-- ── База данных ────────────────────────────────────── -->
    <div class="card settings-card">
      <div class="card-header"><span class="card-title">🗃️ База данных</span></div>
      <div class="db-actions">
        <button class="btn-outline" onclick="exportDB()">📤 Экспорт JSON</button>
        <button class="btn-outline" onclick="importDB()">📥 Импорт JSON</button>
        <button class="btn-danger" onclick="clearDB()">🗑️ Очистить всё</button>
      </div>
      <div class="db-info-grid">
        <div class="db-info-item"><span class="db-info-label">Версия API</span><span id="dbVersion" class="db-info-val">—</span></div>
        <div class="db-info-item"><span class="db-info-label">Размер</span><span id="dbSize" class="db-info-val">—</span></div>
        <div class="db-info-item"><span class="db-info-label">Обновлено</span><span id="dbLastUpdate" class="db-info-val">—</span></div>
      </div>
    </div>

    <!-- ── Модули ──────────────────────────────────────────── -->
    <div class="card settings-card">
      <div class="card-header"><span class="card-title">🧩 Модули системы</span></div>
      <div id="modulesGrid" class="modules-grid">
        <div class="empty-state"><p>Нет подключённых модулей</p></div>
      </div>
    </div>

  </div><!-- /settings-grid -->
</div><!-- /page-settings -->

</main>
</div><!-- /app-wrapper -->


<!-- ════════════════════════════════════════════════════════
     МОДАЛ — ЗАКАЗ
════════════════════════════════════════════════════════ -->
<div id="orderModal" class="modal-overlay">
  <div class="modal modal-large">
    <div class="modal-header">
      <h2 id="orderModalTitle">Создание заказа</h2>
      <button class="modal-close" onclick="closeModal('orderModal')">✕</button>
    </div>
    <div class="modal-body">
      <input type="hidden" id="ord_edit_id">

      <!-- Базовая инфо -->
      <div class="form-row">
        <div class="form-group">
          <label>№ Заказа</label>
          <input type="text" id="ord_num" class="form-input" readonly>
        </div>
        <div class="form-group">
          <label>Дата приёма</label>
          <input type="datetime-local" id="ord_date" class="form-input">
        </div>
        <div class="form-group">
          <label>Срок выдачи</label>
          <input type="datetime-local" id="ord_deadline" class="form-input">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group flex-2">
          <label>Клиент</label>
          <input type="text" id="ord_client" class="form-input" placeholder="Имя клиента" list="clientsList" autocomplete="off">
          <datalist id="clientsList"></datalist>
        </div>
        <div class="form-group">
          <label>Телефон</label>
          <input type="tel" id="ord_phone" class="form-input" placeholder="+7 (999) 000-00-00">
        </div>
        <div class="form-group">
          <label>Менеджер</label>
          <input type="text" id="ord_manager" class="form-input" placeholder="Имя менеджера">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label>Статус</label>
          <select id="ord_status" class="form-input">
            <option value="new">🆕 Новый</option>
            <option value="work">⚙️ В работе</option>
            <option value="ready">✅ Готов</option>
            <option value="done">📦 Выдан</option>
            <option value="cancel">❌ Отменён</option>
          </select>
        </div>
        <div class="form-group">
          <label>Категория бизнеса</label>
          <select id="ord_bizcat" class="form-input">
            <option value="">— не указано —</option>
            <option>Частный клиент</option>
            <option>ИП / Самозанятый</option>
            <option>Малый бизнес</option>
            <option>Средний бизнес</option>
            <option>Крупная компания</option>
            <option>Госструктура</option>
            <option>НКО / Некоммерческая</option>
          </select>
        </div>
        <div class="form-group">
          <label>Способ оплаты</label>
          <select id="ord_payment" class="form-input">
            <option>Наличные</option>
            <option>Карта (терминал)</option>
            <option>СБП</option>
            <option>Безнал (счёт)</option>
            <option>Предоплата</option>
            <option>В кредит</option>
          </select>
        </div>
      </div>

      <!-- Вид услуги -->
      <div class="form-section-title">Вид услуги</div>
      <div class="service-tabs">
        <button type="button" class="order-service-tab active" onclick="switchServiceTab('photo',this)">📸 Фото</button>
        <button type="button" class="order-service-tab" onclick="switchServiceTab('copy',this)">🖨️ Копи</button>
        <button type="button" class="order-service-tab" onclick="switchServiceTab('banner',this)">🏳️ Баннер</button>
        <button type="button" class="order-service-tab" onclick="switchServiceTab('design',this)">🎨 Дизайн</button>
        <button type="button" class="order-service-tab" onclick="switchServiceTab('business',this)">💼 Бизнес</button>
        <button type="button" class="order-service-tab" onclick="switchServiceTab('wide',this)">🖼️ Широкий</button>
        <button type="button" class="order-service-tab" onclick="switchServiceTab('promo',this)">🎁 Сувенирка</button>
        <button type="button" class="order-service-tab" onclick="switchServiceTab('other',this)">⚙️ Прочее</button>
      </div>

      <!-- ── ФОТОПЕЧАТЬ ── -->
      <div id="stab-photo" class="service-tab-content active">
        <div class="size-matrix" id="sizeMatrix-photo">
          <div class="size-matrix-title">Формат фото:</div>
          <div class="size-buttons">
            <button type="button" class="size-btn" onclick="selectSize(this,'photo')">9×13</button>
            <button type="button" class="size-btn" onclick="selectSize(this,'photo')">10×15</button>
            <button type="button" class="size-btn" onclick="selectSize(this,'photo')">13×18</button>
            <button type="button" class="size-btn" onclick="selectSize(this,'photo')">15×21</button>
            <button type="button" class="size-btn" onclick="selectSize(this,'photo')">20×30</button>
            <button type="button" class="size-btn" onclick="selectSize(this,'photo')">30×40</button>
            <button type="button" class="size-btn" onclick="selectSize(this,'photo')">30×45</button>
            <button type="button" class="size-btn" onclick="selectSize(this,'photo')">40×60</button>
            <button type="button" class="size-btn" onclick="selectSize(this,'photo')">50×75</button>
            <button type="button" class="size-btn" onclick="selectSize(this,'photo')">60×90</button>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group"><label>Количество</label><input type="number" id="photo_qty" class="form-input" placeholder="1" min="1" oninput="calcTotal()"></div>
          <div class="form-group">
            <label>Материал</label>
            <select id="photo_material" class="form-input">
              <option>Глянец</option><option>Матовый</option><option>Шелк</option>
              <option>Холст</option><option>Магнит</option>
            </select>
          </div>
          <div class="form-group"><label>Цена за шт, ₽</label><input type="number" id="photo_price" class="form-input" placeholder="0" oninput="calcTotal()"></div>
        </div>
        <div class="form-section-title">Дополнительно:</div>
        <div class="checkboxes-row">
          <label class="checkbox-item" onclick="toggleCheck(this)"><span class="checkbox-dot"></span><input type="checkbox" style="display:none"> Ламинация</label>
          <label class="checkbox-item" onclick="toggleCheck(this)"><span class="checkbox-dot"></span><input type="checkbox" style="display:none"> Рамка</label>
          <label class="checkbox-item" onclick="toggleCheck(this)"><span class="checkbox-dot"></span><input type="checkbox" style="display:none"> Вырезка</label>
          <label class="checkbox-item" onclick="toggleCheck(this)"><span class="checkbox-dot"></span><input type="checkbox" style="display:none"> Срочно</label>
          <label class="checkbox-item" onclick="toggleCheck(this)"><span class="checkbox-dot"></span><input type="checkbox" style="display:none"> Коллаж</label>
          <label class="checkbox-item" onclick="toggleCheck(this)"><span class="checkbox-dot"></span><input type="checkbox" style="display:none"> Ретушь</label>
        </div>
      </div>

      <!-- ── КОПИРОВАНИЕ ── -->
      <div id="stab-copy" class="service-tab-content">
        <div class="size-matrix" id="sizeMatrix-copy">
          <div class="size-matrix-title">Формат:</div>
          <div class="size-buttons">
            <button type="button" class="size-btn" onclick="selectSize(this,'copy')">A6</button>
            <button type="button" class="size-btn" onclick="selectSize(this,'copy')">A5</button>
            <button type="button" class="size-btn" onclick="selectSize(this,'copy')">A4</button>
            <button type="button" class="size-btn" onclick="selectSize(this,'copy')">A3</button>
            <button type="button" class="size-btn" onclick="selectSize(this,'copy')">A2</button>
            <button type="button" class="size-btn" onclick="selectSize(this,'copy')">A1</button>
            <button type="button" class="size-btn" onclick="selectSize(this,'copy')">A0</button>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group"><label>Количество</label><input type="number" id="copy_qty" class="form-input" placeholder="1" oninput="calcTotal()"></div>
          <div class="form-group">
            <label>Стороны</label>
            <select id="copy_sides" class="form-input">
              <option value="1">1 сторона</option>
              <option value="2">2 стороны</option>
            </select>
          </div>
          <div class="form-group"><label>Цена за лист, ₽</label><input type="number" id="copy_price" class="form-input" placeholder="0" oninput="calcTotal()"></div>
        </div>
        <div class="form-section-title">Дополнительно:</div>
        <div class="checkboxes-row">
          <label class="checkbox-item" onclick="toggleCheck(this)"><span class="checkbox-dot"></span><input type="checkbox" style="display:none"> Цветная</label>
          <label class="checkbox-item" onclick="toggleCheck(this)"><span class="checkbox-dot"></span><input type="checkbox" style="display:none"> Чёрно-белая</label>
          <label class="checkbox-item" onclick="toggleCheck(this)"><span class="checkbox-dot"></span><input type="checkbox" style="display:none"> Ламинация</label>
          <label class="checkbox-item" onclick="toggleCheck(this)"><span class="checkbox-dot"></span><input type="checkbox" style="display:none"> Брошюровка</label>
          <label class="checkbox-item" onclick="toggleCheck(this)"><span class="checkbox-dot"></span><input type="checkbox" style="display:none"> Срочно</label>
        </div>
      </div>

      <!-- ── БАННЕР ── -->
      <div id="stab-banner" class="service-tab-content">
        <div class="size-matrix" id="sizeMatrix-banner">
          <div class="size-matrix-title">Стандартные размеры (м):</div>
          <div class="size-buttons">
            <button type="button" class="size-btn" onclick="selectSize(this,'banner')">1×2</button>
            <button type="button" class="size-btn" onclick="selectSize(this,'banner')">1×3</button>
            <button type="button" class="size-btn" onclick="selectSize(this,'banner')">2×3</button>
            <button type="button" class="size-btn" onclick="selectSize(this,'banner')">2×4</button>
            <button type="button" class="size-btn" onclick="selectSize(this,'banner')">3×4</button>
            <button type="button" class="size-btn" onclick="selectSize(this,'banner')">3×6</button>
            <button type="button" class="size-btn" onclick="selectSize(this,'banner')">4×6</button>
            <button type="button" class="size-btn" onclick="selectSize(this,'banner')">4×8</button>
            <button type="button" class="size-btn" onclick="selectSize(this,'banner')">5×10</button>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group"><label>Ширина (м)</label><input type="number" id="ban_w" class="form-input" placeholder="2.0" step="0.1" oninput="calcBannerArea()"></div>
          <div class="form-group"><label>Высота (м)</label><input type="number" id="ban_h" class="form-input" placeholder="3.0" step="0.1" oninput="calcBannerArea()"></div>
          <div class="form-group"><label>Площадь (м²)</label><input type="number" id="ban_area" class="form-input" readonly></div>
          <div class="form-group"><label>Цена за м², ₽</label><input type="number" id="ban_price" class="form-input" placeholder="0" oninput="calcBannerArea()"></div>
          <div class="form-group"><label>Кол-во шт</label><input type="number" id="ban_qty" class="form-input" placeholder="1" min="1" oninput="calcBannerArea()"></div>
        </div>
        <div class="form-section-title">Дополнительно:</div>
        <div class="checkboxes-row">
          <label class="checkbox-item" onclick="toggleCheck(this)"><span class="checkbox-dot"></span><input type="checkbox" style="display:none"> Люверсы</label>
          <label class="checkbox-item" onclick="toggleCheck(this)"><span class="checkbox-dot"></span><input type="checkbox" style="display:none"> Подрубка</label>
          <label class="checkbox-item" onclick="toggleCheck(this)"><span class="checkbox-dot"></span><input type="checkbox" style="display:none"> Карманы</label>
          <label class="checkbox-item" onclick="toggleCheck(this)"><span class="checkbox-dot"></span><input type="checkbox" style="display:none"> Монтаж</label>
          <label class="checkbox-item" onclick="toggleCheck(this)"><span class="checkbox-dot"></span><input type="checkbox" style="display:none"> Дизайн</label>
          <label class="checkbox-item" onclick="toggleCheck(this)"><span class="checkbox-dot"></span><input type="checkbox" style="display:none"> Срочно</label>
        </div>
      </div>

      <!-- ── ШИРОКОФОРМАТ ── -->
      <div id="stab-wide" class="service-tab-content">
        <div class="size-matrix" id="sizeMatrix-wide">
          <div class="size-matrix-title">Стандартные форматы (см):</div>
          <div class="size-buttons">
            <button type="button" class="size-btn" onclick="selectSize(this,'wide')">30×40</button>
            <button type="button" class="size-btn" onclick="selectSize(this,'wide')">40×60</button>
            <button type="button" class="size-btn" onclick="selectSize(this,'wide')">50×70</button>
            <button type="button" class="size-btn" onclick="selectSize(this,'wide')">60×80</button>
            <button type="button" class="size-btn" onclick="selectSize(this,'wide')">60×90</button>
            <button type="button" class="size-btn" onclick="selectSize(this,'wide')">70×100</button>
            <button type="button" class="size-btn" onclick="selectSize(this,'wide')">80×120</button>
            <button type="button" class="size-btn" onclick="selectSize(this,'wide')">100×150</button>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group"><label>Ширина (см)</label><input type="number" id="wide_w" class="form-input" placeholder="60" oninput="calcWideArea()"></div>
          <div class="form-group"><label>Высота (см)</label><input type="number" id="wide_h" class="form-input" placeholder="90" oninput="calcWideArea()"></div>
          <div class="form-group"><label>Площадь (м²)</label><input type="number" id="wide_area" class="form-input" readonly></div>
          <div class="form-group"><label>Цена за м², ₽</label><input type="number" id="wide_price" class="form-input" placeholder="0" oninput="calcWideArea()"></div>
        </div>
        <div class="form-section-title">Дополнительно:</div>
        <div class="checkboxes-row">
          <label class="checkbox-item" onclick="toggleCheck(this)"><span class="checkbox-dot"></span><input type="checkbox" style="display:none"> Ламинация</label>
          <label class="checkbox-item" onclick="toggleCheck(this)"><span class="checkbox-dot"></span><input type="checkbox" style="display:none"> На пенокартон</label>
          <label class="checkbox-item" onclick="toggleCheck(this)"><span class="checkbox-dot"></span><input type="checkbox" style="display:none"> Постер-рама</label>
          <label class="checkbox-item" onclick="toggleCheck(this)"><span class="checkbox-dot"></span><input type="checkbox" style="display:none"> Холст+натяжка</label>
          <label class="checkbox-item" onclick="toggleCheck(this)"><span class="checkbox-dot"></span><input type="checkbox" style="display:none"> Срочно</label>
        </div>
      </div>

      <!-- ── ДИЗАЙН ── -->
      <div id="stab-design" class="service-tab-content">
        <div class="form-row">
          <div class="form-group">
            <label>Формат файла</label>
            <select id="des_format" class="form-input">
              <option>PDF</option><option>AI</option><option>CDR</option>
              <option>PSD</option><option>PNG</option><option>JPG</option>
            </select>
          </div>
          <div class="form-group"><label>Правок включено</label><input type="number" id="des_revisions" class="form-input" placeholder="2" min="0"></div>
          <div class="form-group"><label>Стоимость, ₽</label><input type="number" id="des_price" class="form-input" placeholder="0" oninput="calcTotal()"></div>
        </div>
        <div class="form-section-title">Тип работы:</div>
        <div class="checkboxes-row">
          <label class="checkbox-item" onclick="toggleCheck(this)"><span class="checkbox-dot"></span><input type="checkbox" style="display:none"> Логотип</label>
          <label class="checkbox-item" onclick="toggleCheck(this)"><span class="checkbox-dot"></span><input type="checkbox" style="display:none"> Визитка</label>
          <label class="checkbox-item" onclick="toggleCheck(this)"><span class="checkbox-dot"></span><input type="checkbox" style="display:none"> Листовка</label>
          <label class="checkbox-item" onclick="toggleCheck(this)"><span class="checkbox-dot"></span><input type="checkbox" style="display:none"> Баннер-макет</label>
          <label class="checkbox-item" onclick="toggleCheck(this)"><span class="checkbox-dot"></span><input type="checkbox" style="display:none"> Фирменный стиль</label>
          <label class="checkbox-item" onclick="toggleCheck(this)"><span class="checkbox-dot"></span><input type="checkbox" style="display:none"> Ретушь фото</label>
          <label class="checkbox-item" onclick="toggleCheck(this)"><span class="checkbox-dot"></span><input type="checkbox" style="display:none"> Вёрстка</label>
          <label class="checkbox-item" onclick="toggleCheck(this)"><span class="checkbox-dot"></span><input type="checkbox" style="display:none"> Срочно ×2</label>
        </div>
      </div>

      <!-- ── БИЗНЕС-ПОЛИГРАФИЯ ── -->
      <div id="stab-business" class="service-tab-content">
        <div class="size-matrix" id="sizeMatrix-business">
          <div class="size-matrix-title">Формат:</div>
          <div class="size-buttons">
            <button type="button" class="size-btn" onclick="selectSize(this,'business')">90×50 (визитка)</button>
            <button type="button" class="size-btn" onclick="selectSize(this,'business')">A6 (листовка)</button>
            <button type="button" class="size-btn" onclick="selectSize(this,'business')">A5</button>
            <button type="button" class="size-btn" onclick="selectSize(this,'business')">A4</button>
            <button type="button" class="size-btn" onclick="selectSize(this,'business')">A3</button>
            <button type="button" class="size-btn" onclick="selectSize(this,'business')">Евробуклет</button>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group"><label>Тираж (шт)</label><input type="number" id="biz_qty" class="form-input" placeholder="100" oninput="calcTotal()"></div>
          <div class="form-group"><label>Цена за шт, ₽</label><input type="number" id="biz_price" class="form-input" placeholder="0" oninput="calcTotal()"></div>
        </div>
        <div class="form-section-title">Дополнительно:</div>
        <div class="checkboxes-row">
          <label class="checkbox-item" onclick="toggleCheck(this)"><span class="checkbox-dot"></span><input type="checkbox" style="display:none"> Ламинация</label>
          <label class="checkbox-item" onclick="toggleCheck(this)"><span class="checkbox-dot"></span><input type="checkbox" style="display:none"> Скругление</label>
          <label class="checkbox-item" onclick="toggleCheck(this)"><span class="checkbox-dot"></span><input type="checkbox" style="display:none"> УФ-лак</label>
          <label class="checkbox-item" onclick="toggleCheck(this)"><span class="checkbox-dot"></span><input type="checkbox" style="display:none"> Тиснение</label>
          <label class="checkbox-item" onclick="toggleCheck(this)"><span class="checkbox-dot"></span><input type="checkbox" style="display:none"> 2-сторонняя</label>
          <label class="checkbox-item" onclick="toggleCheck(this)"><span class="checkbox-dot"></span><input type="checkbox" style="display:none"> Срочно</label>
        </div>
      </div>

      <!-- ── СУВЕНИРКА ── -->
      <div id="stab-promo" class="service-tab-content">
        <div class="form-row">
          <div class="form-group"><label>Количество</label><input type="number" id="promo_qty" class="form-input" placeholder="1" oninput="calcTotal()"></div>
          <div class="form-group"><label>Цена за шт, ₽</label><input type="number" id="promo_price" class="form-input" placeholder="0" oninput="calcTotal()"></div>
        </div>
        <div class="form-section-title">Вид продукции:</div>
        <div class="checkboxes-row">
          <label class="checkbox-item" onclick="toggleCheck(this)"><span class="checkbox-dot"></span><input type="checkbox" style="display:none"> Кружка</label>
          <label class="checkbox-item" onclick="toggleCheck(this)"><span class="checkbox-dot"></span><input type="checkbox" style="display:none"> Футболка</label>
          <label class="checkbox-item" onclick="toggleCheck(this)"><span class="checkbox-dot"></span><input type="checkbox" style="display:none"> Магнит</label>
          <label class="checkbox-item" onclick="toggleCheck(this)"><span class="checkbox-dot"></span><input type="checkbox" style="display:none"> Значок</label>
          <label class="checkbox-item" onclick="toggleCheck(this)"><span class="checkbox-dot"></span><input type="checkbox" style="display:none"> Пакет</label>
          <label class="checkbox-item" onclick="toggleCheck(this)"><span class="checkbox-dot"></span><input type="checkbox" style="display:none"> Наклейка</label>
          <label class="checkbox-item" onclick="toggleCheck(this)"><span class="checkbox-dot"></span><input type="checkbox" style="display:none"> Кепка</label>
          <label class="checkbox-item" onclick="toggleCheck(this)"><span class="checkbox-dot"></span><input type="checkbox" style="display:none"> Бейдж</label>
          <label class="checkbox-item" onclick="toggleCheck(this)"><span class="checkbox-dot"></span><input type="checkbox" style="display:none"> Пазл</label>
        </div>
      </div>

      <!-- ── ПРОЧЕЕ ── -->
      <div id="stab-other" class="service-tab-content">
        <div class="form-row">
          <div class="form-group flex-2"><label>Описание работы</label><input type="text" id="other_desc" class="form-input" placeholder="Опишите работу"></div>
          <div class="form-group"><label>Кол-во</label><input type="number" id="other_qty" class="form-input" placeholder="1" oninput="calcTotal()"></div>
          <div class="form-group"><label>Цена, ₽</label><input type="number" id="other_price" class="form-input" placeholder="0" oninput="calcTotal()"></div>
        </div>
      </div>

      <!-- Комментарий и файлы -->
      <div class="form-row" style="margin-top:12px">
        <div class="form-group flex-2">
          <label>Комментарий</label>
          <textarea id="ord_comment" class="form-input" rows="2" placeholder="Пожелания, особые условия..."></textarea>
        </div>
      </div>

      <!-- Файлы -->
      <div class="form-section-title">📎 Файлы макета</div>
      <div class="file-upload-area" id="fileDropZone"
           ondragover="event.preventDefault();this.classList.add('dragover')"
           ondragleave="this.classList.remove('dragover')"
           ondrop="handleFileDrop(event)">
        <input type="file" id="ord_files" multiple accept="image/*,.pdf,.ai,.cdr,.eps,.psd,.zip,.svg"
               style="display:none" onchange="handleFileSelect(this.files)">
        <div class="file-drop-text" onclick="document.getElementById('ord_files').click()">
          📁 Перетащите файлы или <u>нажмите для выбора</u>
        </div>
        <div id="fileList" class="file-list"></div>
      </div>

      <!-- Итоговая сумма -->
      <div class="order-total-section">
        <div class="order-total-row">
          <div class="form-group">
            <label>💰 Итого, ₽</label>
            <input type="number" id="ord_total" class="form-input form-input-large" placeholder="0" oninput="updateTotalDisplay()">
          </div>
          <div class="form-group">
            <label>Предоплата, ₽</label>
            <input type="number" id="ord_prepay" class="form-input" placeholder="0">
          </div>
          <div class="order-total-display" id="ordTotalDisplay">0 ₽</div>
        </div>
      </div>

    </div><!-- /modal-body -->
    <div class="modal-footer">
      <button class="btn-outline" onclick="printOrderForm('client')">🖨️ Квитанция</button>
      <button class="btn-outline" onclick="printOrderForm('manager')">📋 Бланк</button>
      <button class="btn-outline" onclick="closeModal('orderModal')">Отмена</button>
      <button class="btn-primary" onclick="saveOrder()">💾 Сохранить заказ</button>
    </div>
  </div>
</div>

<!-- ════════════════════════════════════════════════════════
     МОДАЛ — ДОХОД
════════════════════════════════════════════════════════ -->
<div id="incomeModal" class="modal-overlay">
  <div class="modal">
    <div class="modal-header">
      <h2>💰 Добавить доход</h2>
      <button class="modal-close" onclick="closeModal('incomeModal')">✕</button>
    </div>
    <div class="modal-body">
      <div class="form-group"><label>Сумма, ₽</label><input type="number" id="inc_amount" class="form-input form-input-large" placeholder="0"></div>
      <div class="form-group">
        <label>Категория</label>
        <select id="inc_cat" class="form-input">
          <option>Фотопечать</option><option>Копирование</option><option>Баннерная печать</option>
          <option>Широкоформатная печать</option><option>Дизайн</option><option>Бизнес-полиграфия</option>
          <option>Сувенирная продукция</option><option>Ламинация</option><option>Брошюровка</option>
          <option>Погашение долга</option><option>Прочее</option>
        </select>
      </div>
      <div class="form-group"><label>Описание</label><input type="text" id="inc_desc" class="form-input" placeholder="Комментарий"></div>
      <div class="form-group">
        <label>Метод оплаты</label>
        <select id="inc_method" class="form-input">
          <option>Наличные</option><option>Карта (терминал)</option>
          <option>СБП</option><option>Безнал (счёт)</option><option>Эквайринг</option>
        </select>
      </div>
      <div class="form-group"><label>Клиент</label><input type="text" id="inc_client" class="form-input" placeholder="Необязательно"></div>
      <div class="form-group"><label>Дата</label><input type="datetime-local" id="inc_date" class="form-input"></div>
    </div>
    <div class="modal-footer">
      <button class="btn-outline" onclick="closeModal('incomeModal')">Отмена</button>
      <button class="btn-income" onclick="saveIncome()">💰 Записать доход</button>
    </div>
  </div>
</div>

<!-- ════════════════════════════════════════════════════════
     МОДАЛ — РАСХОД
════════════════════════════════════════════════════════ -->
<div id="expenseModal" class="modal-overlay">
  <div class="modal">
    <div class="modal-header">
      <h2>📤 Добавить расход</h2>
      <button class="modal-close" onclick="closeModal('expenseModal')">✕</button>
    </div>
    <div class="modal-body">
      <div class="form-group"><label>Сумма, ₽</label><input type="number" id="exp_amount" class="form-input form-input-large" placeholder="0"></div>
      <div class="form-group">
        <label>Категория</label>
        <select id="exp_cat" class="form-input">
          <option>Расходные материалы</option><option>Бумага</option><option>Чернила / Тонер</option>
          <option>Баннерные материалы</option><option>Обслуживание техники</option>
          <option>Аренда</option><option>Зарплата</option><option>Реклама</option>
          <option>Коммунальные</option><option>Прочее</option>
        </select>
      </div>
      <div class="form-group"><label>Описание</label><input type="text" id="exp_desc" class="form-input" placeholder="Комментарий"></div>
      <div class="form-group">
        <label>Метод оплаты</label>
        <select id="exp_method" class="form-input">
          <option>Наличные</option><option>Карта</option><option>Безнал</option>
        </select>
      </div>
      <div class="form-group"><label>Дата</label><input type="datetime-local" id="exp_date" class="form-input"></div>
    </div>
    <div class="modal-footer">
      <button class="btn-outline" onclick="closeModal('expenseModal')">Отмена</button>
      <button class="btn-expense" onclick="saveExpense()">📤 Записать расход</button>
    </div>
  </div>
</div>

<!-- ════════════════════════════════════════════════════════
     МОДАЛ — ОПЛАТА ПРИ ВЫДАЧЕ
════════════════════════════════════════════════════════ -->
<div id="paymentModal" class="modal-overlay">
  <div class="modal">
    <div class="modal-header">
      <h2>💳 Оплата при выдаче</h2>
      <button class="modal-close" onclick="closeModal('paymentModal')">✕</button>
    </div>
    <div class="modal-body">
      <div id="paymentModalInfo" class="payment-info-block"></div>
      <div class="form-group">
        <label>Метод оплаты остатка</label>
        <select id="paymentModalMethod" class="form-input">
          <option>Наличные</option><option>Карта (терминал)</option>
          <option>СБП</option><option>Безнал (счёт)</option>
        </select>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn-outline" onclick="closeModal('paymentModal');Order._confirmDone(false)">⏭️ Выдать без оплаты</button>
      <button class="btn-primary" onclick="Order._confirmDone(true)">✅ Подтвердить оплату</button>
    </div>
  </div>
</div>

<!-- ════════════════════════════════════════════════════════
     МОДАЛ — КЛИЕНТ
════════════════════════════════════════════════════════ -->
<div id="clientModal" class="modal-overlay">
  <div class="modal">
    <div class="modal-header">
      <h2>👤 Клиент</h2>
      <button class="modal-close" onclick="closeModal('clientModal')">✕</button>
    </div>
    <div class="modal-body">
      <input type="hidden" id="cli_edit_id">
      <div class="form-group"><label>Имя / Компания *</label><input type="text" id="cli_name" class="form-input" placeholder="Иванов Иван"></div>
      <div class="form-group">
        <label>Тип</label>
        <select id="cli_type" class="form-input">
          <option>Физическое лицо</option><option>ИП</option><option>ООО</option>
          <option>АО</option><option>Самозанятый</option>
        </select>
      </div>
      <div class="form-group"><label>Телефон</label><input type="tel" id="cli_phone" class="form-input"></div>
      <div class="form-group"><label>Email</label><input type="email" id="cli_email" class="form-input"></div>
      <div class="form-group"><label>Адрес</label><input type="text" id="cli_address" class="form-input"></div>
      <div class="form-group"><label>ИНН</label><input type="text" id="cli_inn" class="form-input"></div>
      <div class="form-group"><label>Скидка, %</label><input type="number" id="cli_discount" class="form-input" placeholder="0" min="0" max="100"></div>
      <div class="form-group"><label>Заметки</label><textarea id="cli_notes" class="form-input" rows="2"></textarea></div>
    </div>
    <div class="modal-footer">
      <button class="btn-outline" onclick="closeModal('clientModal')">Отмена</button>
      <button class="btn-primary" onclick="saveClient()">💾 Сохранить</button>
    </div>
  </div>
</div>

<!-- ════════════════════════════════════════════════════════
     МОДАЛ — ЗАМЕТКА
════════════════════════════════════════════════════════ -->
<div id="noteModal" class="modal-overlay">
  <div class="modal">
    <div class="modal-header">
      <h2>📝 Заметка</h2>
      <button class="modal-close" onclick="closeModal('noteModal')">✕</button>
    </div>
    <div class="modal-body">
      <div class="form-group"><label>Заголовок</label><input type="text" id="note_title" class="form-input" placeholder="Заголовок заметки"></div>
      <div class="form-group"><label>Текст</label><textarea id="note_body" class="form-input" rows="4" placeholder="Текст заметки..."></textarea></div>
      <div class="form-group">
        <label>Приоритет</label>
        <select id="note_priority" class="form-input">
          <option value="normal">Обычная</option>
          <option value="info">Информация</option>
          <option value="important">⚠️ Важная</option>
          <option value="urgent">🚨 Срочно!</option>
        </select>
      </div>
      <div class="form-group"><label>Смена / Сотрудник</label><input type="text" id="note_shift" class="form-input" placeholder="Необязательно"></div>
    </div>
    <div class="modal-footer">
      <button class="btn-outline" onclick="closeModal('noteModal')">Отмена</button>
      <button class="btn-primary" onclick="saveNote()">💾 Сохранить</button>
    </div>
  </div>
</div>

<!-- ════════════════════════════════════════════════════════
     МОДАЛ — СКЛАД: ДОБАВИТЬ
════════════════════════════════════════════════════════ -->
<div id="warehouseAddModal" class="modal-overlay">
  <div class="modal">
    <div class="modal-header">
      <h2>📦 Добавить позицию</h2>
      <button class="modal-close" onclick="closeModal('warehouseAddModal')">✕</button>
    </div>
    <div class="modal-body">
      <div class="form-group"><label>Наименование *</label><input type="text" id="wh_name" class="form-input" placeholder="Бумага А4 80г/м²"></div>
      <div class="form-group">
        <label>Категория</label>
        <select id="wh_cat" class="form-input">
          <option>Бумага</option><option>Чернила / Тонер</option><option>Баннерные материалы</option>
          <option>Плёнки и самоклейка</option><option>Переплётные материалы</option>
          <option>Химия и обслуживание</option><option>Прочее</option>
        </select>
      </div>
      <div class="form-group"><label>Ед. измерения</label><input type="text" id="wh_unit" class="form-input" value="шт"></div>
      <div class="form-group"><label>Остаток</label><input type="number" id="wh_qty" class="form-input" placeholder="0" step="0.01"></div>
      <div class="form-group"><label>Минимальный остаток</label><input type="number" id="wh_minqty" class="form-input" placeholder="0" step="0.01"></div>
      <div class="form-group"><label>Цена за ед., ₽</label><input type="number" id="wh_price" class="form-input" placeholder="0"></div>
    </div>
    <div class="modal-footer">
      <button class="btn-outline" onclick="closeModal('warehouseAddModal')">Отмена</button>
      <button class="btn-primary" onclick="saveWarehouseItem()">💾 Добавить</button>
    </div>
  </div>
</div>

<!-- ════════════════════════════════════════════════════════
     МОДАЛ — СКЛАД: ДЕЙСТВИЕ
════════════════════════════════════════════════════════ -->
<div id="warehouseActionModal" class="modal-overlay">
  <div class="modal">
    <div class="modal-header">
      <h2 id="whActionTitle">Действие со складом</h2>
      <button class="modal-close" onclick="closeModal('warehouseActionModal')">✕</button>
    </div>
    <div class="modal-body">
      <input type="hidden" id="wh_action_id">
      <input type="hidden" id="wh_action_type">
      <div class="wh-action-info">
        <strong id="whActionItemName">—</strong>
        <span>Текущий остаток: <b id="whActionCurrentQty">—</b></span>
      </div>
      <div class="form-group"><label>Количество</label><input type="number" id="wh_action_qty" class="form-input form-input-large" placeholder="0" step="0.01"></div>
    </div>
    <div class="modal-footer">
      <button class="btn-outline" onclick="closeModal('warehouseActionModal')">Отмена</button>
      <button class="btn-primary" onclick="executeWarehouseAction()">✅ Выполнить</button>
    </div>
  </div>
</div>

<!-- ════════════════════════════════════════════════════════
     МОДАЛ — СОБЫТИЕ КАЛЕНДАРЯ
════════════════════════════════════════════════════════ -->
<div id="calEventModal" class="modal-overlay">
  <div class="modal">
    <div class="modal-header">
      <h2>📅 Новое событие</h2>
      <button class="modal-close" onclick="closeModal('calEventModal')">✕</button>
    </div>
    <div class="modal-body">
      <div class="form-group"><label>Заголовок *</label><input type="text" id="cal_title" class="form-input" placeholder="Название задачи"></div>
      <div class="form-group"><label>Дата</label><input type="date" id="cal_date" class="form-input"></div>
      <div class="form-group"><label>Время</label><input type="time" id="cal_time" class="form-input"></div>
      <div class="form-group">
        <label>Тип</label>
        <select id="cal_type" class="form-input">
          <option value="task">Задача</option>
          <option value="deadline">Дедлайн</option>
          <option value="meeting">Встреча</option>
          <option value="reminder">Напоминание</option>
        </select>
      </div>
      <div class="form-group"><label>Цвет</label><input type="color" id="cal_color" class="form-input" value="#7c3aed"></div>
      <div class="form-group"><label>Заметка</label><textarea id="cal_note" class="form-input" rows="2"></textarea></div>
    </div>
    <div class="modal-footer">
      <button class="btn-outline" onclick="closeModal('calEventModal')">Отмена</button>
      <button class="btn-primary" onclick="saveCalEvent()">💾 Сохранить</button>
    </div>
  </div>
</div>

<script src="/js/app.js"></script>
<script src="/js/modules.js"></script>
</body>
</html>