/* ===============================
   LOGIN FORM VALIDATION
================================ */
function validateLoginForm() {
    let username = document.getElementById("username").value.trim();
    let password = document.getElementById("password").value.trim();

    if (username === "") {
        alert("Username is required");
        document.getElementById("username").focus();
        return false;
    }

    if (password === "") {
        alert("Password is required");
        document.getElementById("password").focus();
        return false;
    }

    if (password.length < 4) {
        alert("Password must be at least 4 characters");
        document.getElementById("password").focus();
        return false;
    }

    return true;
}

/* ===============================
   ADD CATEGORY VALIDATION
================================ */
function validateCategoryForm() {
    let category = document.getElementById("category_name").value.trim();

    if (category === "") {
        alert("Category name is required");
        return false;
    }

    return true;
}

/* ===============================
   ADD AUTHOR VALIDATION
================================ */
function validateAuthorForm() {
    let author = document.getElementById("author_name").value.trim();

    if (author === "") {
        alert("Author name is required");
        return false;
    }

    return true;
}

/* ===============================
   ADD BOOK VALIDATION
================================ */
function validateBookForm() {
    let title = document.getElementById("title").value.trim();
    let category = document.getElementById("category_id").value;
    let author = document.getElementById("author_id").value;

    if (title === "") {
        alert("Book title is required");
        return false;
    }

    if (category === "") {
        alert("Please select a category");
        return false;
    }

    if (author === "") {
        alert("Please select an author");
        return false;
    }

    return true;
}

/* ===============================
   ISSUE BOOK VALIDATION (STAFF)
================================ */
function validateIssueBookForm() {
    let student = document.querySelector("select[name='student_id']").value;
    let book = document.querySelector("select[name='copy_id']").value;

    if (student === "") {
        alert("Please select a student");
        return false;
    }

    if (book === "") {
        alert("Please select a book");
        return false;
    }

    return true;
}

/* ===============================
   RETURN BOOK VALIDATION
================================ */
function validateReturnBookForm() {
    let borrow = document.querySelector("select[name='borrow_id']").value;

    if (borrow === "") {
        alert("Please select a borrowed book");
        return false;
    }

    return true;
}

/* ===============================
   STUDENT SEARCH VALIDATION
================================ */
function validateSearchForm() {
    let keyword = document.getElementById("search").value.trim();

    if (keyword === "") {
        alert("Please enter a search keyword");
        return false;
    }

    return true;
}
