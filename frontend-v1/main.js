// ===== عناصر الإعارات =====
const toolName = document.getElementById('ToolName');
const borrower = document.getElementById('ToolType');
const studentId = document.getElementById('Funct');
const loanDate = document.getElementById('InstrumentDate');
const returnDate = document.getElementById('ToolHealth');
const quantity = document.getElementById('Quantity');
const saveLoan = document.getElementById('submit');
const search = document.getElementById('search');

// ===== عناصر المعدات =====
const deviceCode = document.getElementById('deviceCode');
const deviceName = document.getElementById('deviceName');
const deviceCategory = document.getElementById('deviceCategory');
const deviceQuantity = document.getElementById('deviceQuantity');
const deviceStatus = document.getElementById('deviceStatus');
const devicePlace = document.getElementById('devicePlace');
const addTool = document.getElementById('addTool');

// ===== البيانات المحفوظة =====
let tools = JSON.parse(localStorage.getItem('tools')) || [];
let loans = JSON.parse(localStorage.getItem('loans')) || [];

let editTool = null;   // رقم الجهاز الذي يتم تعديله
let editLoan = null;   // رقم الإعارة التي يتم تعديلها
let searchMood = 'device';

function saveData() {
    localStorage.setItem('tools', JSON.stringify(tools));
    localStorage.setItem('loans', JSON.stringify(loans));
}

// ===== دوال مساعدة =====
// تمنع تنفيذ أي كود يكتبه المستخدم داخل الحقول
function safe(text) {
    return String(text)
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;');
}

function same(x, y) {
    return x.toLowerCase() === y.toLowerCase();
}

// كم قطعة معارة من هذا الجهاز
function loanedOf(name) {
    return loans.reduce((sum, loan) =>
        same(loan.device, name) ? sum + loan.quantity : sum, 0);
}

// ===== المعدات: إضافة وتعديل =====
addTool.onclick = function () {
    const tool = {
        code: deviceCode.value.trim(),
        name: deviceName.value.trim(),
        category: deviceCategory.value.trim(),
        quantity: Number(deviceQuantity.value),
        status: deviceStatus.value,
        place: devicePlace.value.trim(),
    };

    if (!tool.code || !tool.name || !Number.isInteger(tool.quantity) || tool.quantity < 1) {
        alert('أدخل رمز الجهاز واسمه وكمية صحيحة');
        return;
    }

    const repeated = tools.some((t, i) =>
        i !== editTool && (same(t.code, tool.code) || same(t.name, tool.name)));
    if (repeated) {
        alert('رمز الجهاز أو اسمه موجود من قبل');
        return;
    }

    if (editTool === null) {
        tools.push(tool);
    } else {
        const oldName = tools[editTool].name;
        // تحديث اسم الجهاز في الإعارات أيضاً
        loans.forEach(loan => {
            if (same(loan.device, oldName)) loan.device = tool.name;
        });
        tools[editTool] = tool;
    }

    saveData();
    clearTool();
    showAll();
};

function clearTool() {
    deviceCode.value = '';
    deviceName.value = '';
    deviceCategory.value = '';
    deviceQuantity.value = '';
    deviceStatus.selectedIndex = 0;
    devicePlace.value = '';
    editTool = null;
    addTool.textContent = 'إضافة جهاز';
}

function showTools() {
    document.getElementById('toolsBody').innerHTML = tools.map((t, i) => `
        <tr>
            <td>${safe(t.code)}</td>
            <td>${safe(t.name)}</td>
            <td>${safe(t.category)}</td>
            <td>${t.quantity}</td>
            <td>${safe(t.status)}</td>
            <td>${safe(t.place)}</td>
            <td><button onclick="updateTool(${i})">تعديل</button></td>
            <td><button onclick="deleteTool(${i})">حذف</button></td>
        </tr>`).join('');
}

function updateTool(i) {
    const t = tools[i];
    deviceCode.value = t.code;
    deviceName.value = t.name;
    deviceCategory.value = t.category;
    deviceQuantity.value = t.quantity;
    deviceStatus.value = t.status;
    devicePlace.value = t.place;
    editTool = i;
    addTool.textContent = 'حفظ التعديل';
    scrollTo({ top: 0, behavior: 'smooth' });
}

function deleteTool(i) {
    if (loanedOf(tools[i].name) > 0) {
        alert('لا يمكن حذف جهاز معار');
        return;
    }
    if (!confirm('هل تريد حذف هذا الجهاز؟')) return;

    tools.splice(i, 1);
    saveData();
    clearTool();
    showAll();
}

// ===== الإعارات: إضافة وتعديل =====
saveLoan.onclick = function () {
    const loan = {
        device: toolName.value.trim(),
        borrower: borrower.value.trim(),
        studentId: studentId.value.trim(),
        loanDate: loanDate.value,
        returnDate: returnDate.value,
        quantity: Number(quantity.value),
    };

    if (!loan.device || !loan.borrower || !loan.studentId || !loan.loanDate ||
        !loan.returnDate || !Number.isInteger(loan.quantity) || loan.quantity < 1) {
        alert('املأ كل الحقول بشكل صحيح');
        return;
    }

    if (loan.returnDate < loan.loanDate) {
        alert('تاريخ الإرجاع قبل تاريخ الإعارة');
        return;
    }

    // منع تسجيل نفس الإعارة مرتين
    const repeated = loans.some((old, i) =>
        i !== editLoan &&
        same(old.device, loan.device) &&
        old.studentId === loan.studentId &&
        old.loanDate === loan.loanDate &&
        old.returnDate === loan.returnDate);

    if (repeated) {
        alert('هذه الإعارة مسجلة من قبل، عدّل الكمية من زر تعديل');
        return;
    }

    if (editLoan === null) {
        loans.push(loan);
    } else {
        loans[editLoan] = loan;
    }

    saveData();
    clearLoan();
    showAll();
};

function clearLoan() {
    toolName.value = '';
    borrower.value = '';
    studentId.value = '';
    loanDate.value = '';
    returnDate.value = '';
    quantity.value = '';
    editLoan = null;
    saveLoan.textContent = 'حفظ';
}

// تعرض الإعارات، وتطبق البحث إذا كان مربع البحث فيه نص
function showLoans() {
    const value = search.value.trim().toLowerCase();
    let table = '';

    loans.forEach((loan, i) => {
        const field = searchMood === 'device' ? loan.device : loan.returnDate;
        if (!field.toLowerCase().includes(value)) return;

        table += `
        <tr>
            <td>${i + 1}</td>
            <td>${safe(loan.device)}</td>
            <td>${safe(loan.borrower)}</td>
            <td>${safe(loan.studentId)}</td>
            <td>${safe(loan.loanDate)}</td>
            <td>${safe(loan.returnDate)}</td>
            <td>${loan.quantity}</td>
            <td><button onclick="updateData(${i})">تعديل</button></td>
            <td><button onclick="deleteData(${i})">حذف</button></td>
        </tr>`;
    });

    document.getElementById('tbody').innerHTML = table;

    document.getElementById('deleteAll').innerHTML = loans.length
        ? `<button onclick="deleteAll()">حذف الكل (${loans.length})</button>`
        : '';
}

function updateData(i) {
    const loan = loans[i];
    toolName.value = loan.device;
    borrower.value = loan.borrower;
    studentId.value = loan.studentId;
    loanDate.value = loan.loanDate;
    returnDate.value = loan.returnDate;
    quantity.value = loan.quantity;
    editLoan = i;
    saveLoan.textContent = 'حفظ التعديل';
    scrollTo({ top: 0, behavior: 'smooth' });
}

function deleteData(i) {
    if (!confirm('هل تريد حذف هذا السجل؟')) return;

    loans.splice(i, 1);
    saveData();
    clearLoan();
    showAll();
}

function deleteAll() {
    if (!confirm('هل تريد حذف كل الإعارات؟')) return;

    loans = [];
    saveData();
    clearLoan();
    showAll();
}

// ===== البحث =====
function getSearchMood(id) {
    searchMood = id === 'searchTitle' ? 'device' : 'date';
    search.placeholder = searchMood === 'device'
        ? 'ابحث باسم الجهاز'
        : 'ابحث بتاريخ الإرجاع، مثال: 2026-11-30';
    search.value = '';
    search.focus();
    showLoans();
}

// الاسم مستخدم في ملف HTML
function searchDate() {
    showLoans();
}

// ===== الإحصائيات =====
function showStats() {
    let total = 0, available = 0, repair = 0;

    tools.forEach(t => {
        total += t.quantity;
        if (t.status === 'سليم') available += Math.max(0, t.quantity - loanedOf(t.name));
        if (t.status === 'قيد الصيانة') repair += t.quantity;
    });

    const loaned = loans.reduce((sum, loan) => sum + loan.quantity, 0);

    document.getElementById('totalCount').textContent = total;
    document.getElementById('availableCount').textContent = available;
    document.getElementById('loanedCount').textContent = loaned;
    document.getElementById('repairCount').textContent = repair;
}

function showAll() {
    showTools();
    showLoans();
    showStats();
}

showAll();