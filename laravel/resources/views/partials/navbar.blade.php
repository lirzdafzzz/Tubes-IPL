<style>
/* GARIS BIRU ATAS */
.
/* GARIS BIRU ATAS */
.top-blue-line {
    height: 27px;
    background: #91cddd;
    width: 100%;
}

/* HEADER */
.navbar {
    width: 100%;
    background: #f1eeeb;
    border-bottom: 1px solid #e7e1dc;
}

/* SUSUNAN HEADER */
.navbar-top {
    max-width: 1320px;
    margin: auto;
    padding: 22px 40px 10px;
    display: grid;
    grid-template-columns: minmax(0, 608px) 1fr;
    align-items: center;
    column-gap: 22px;
}

/* LOGO */
.brand-logo {
    grid-column: 1 / -1;
    display: block;
    width: fit-content;
    text-decoration: none;
    color: #638f49;
    font-family: Arial Black, Arial, sans-serif;
    font-size: 52px;
    font-weight: 900;
    letter-spacing: -4px;
    line-height: 1;
    -webkit-text-stroke: 1px #638f49;
    white-space: nowrap;
    margin-bottom: 17px;
}

.brand-logo span {
    color: #e17b32;
    -webkit-text-stroke: 1px #e17b32;
}

/* PENCARIAN */
.search-box {
    width: 100%;
    height: 68px;
    display: flex;
    border: 2px solid #bd895f;
    border-radius: 40px;
    background: #f8f5f2;
    overflow: hidden;
}

.search-box input {
    flex: 1;
    min-width: 0;
    border: none;
    outline: none;
    background: transparent;
    padding: 0 28px;
    font-size: 21px;
    font-family: Arial, sans-serif;
}

.search-box input::placeholder {
    color: #555;
    opacity: 1;
}

.search-box button {
    width: 73px;
    height: 64px;
    border: none;
    border-radius: 50%;
    background: #d9780c;
    color: white;
    font-size: 30px;
    cursor: pointer;
}

/* IKON KANAN */
.nav-links {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 23px;
    white-space: nowrap;
}

.nav-links a {
    text-decoration: none;
    color: #426f91;
    font-size: 17px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.nav-links a:hover {
    color: #d97817;
}

/* KATEGORI */
.category-bar {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 30px;
    height: 77px;
    border-top: 1px solid #e8e2dc;
    background: #f1eeeb;
}

.category-bar a {
    color: #a45b32;
    font-size: 18px;
    font-weight: 500;
    text-decoration: none;
}

.category-bar a:hover {
    color: #d97817;
}

/* RESPONSIVE */
@media(max-width: 900px) {
    .navbar-top {
        grid-template-columns: 1fr;
        padding: 15px 20px;
    }

    .brand-logo {
        font-size: 40px;
    }

    .nav-links {
        justify-content: flex-start;
        margin-top: 12px;
        flex-wrap: wrap;
    }

    .search-box {
        height: 48px;
    }

    .search-box button {
        height: 44px;
        width: 50px;
    }

    .category-bar {
        overflow-x: auto;
        justify-content: flex-start;
        padding: 0 20px;
    }
}
</style>
