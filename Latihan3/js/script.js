const themeToggle = document.getElementById("themeToggle")

if (localStorage.getItem("theme") === "dark") {
    document.body.classList.add("bg-dark", "text-white")
    themeToggle.innerHTML = `<i class="bi bi-sun-fill"></i> Light Mode`
}

themeToggle.addEventListener("click", () => {

    document.body.classList.toggle("bg-dark")
    document.body.classList.toggle("text-white")

    if (document.body.classList.contains("bg-dark")) {
        localStorage.setItem("theme", "dark")
        themeToggle.innerHTML = `<i class="bi bi-sun-fill"></i> Light Mode`
    } else {
        localStorage.setItem("theme", "light")
        themeToggle.innerHTML = `<i class="bi bi-moon-fill"></i> Dark Mode`
    }
})

const tombolBeli = document.querySelectorAll(".btn-beli")

tombolBeli.forEach(button => {

    button.addEventListener("click", () => {

        const card = button.closest(".card")
        const hargaText = card.querySelector("h6")
        const namaMenu = card.querySelector(".card-title").innerText

        let stokElement = card.querySelector(".stok")

        if (!stokElement) {
            stokElement = document.createElement("p")
            stokElement.classList.add("stok")
            stokElement.innerText = "Stok: 10"
            card.querySelector(".card-body").appendChild(stokElement)
        }

        let stok = parseInt(stokElement.innerText.replace("Stok: ", ""))

        if (stok > 0) {
            stok--
            stokElement.innerText = "Stok: " + stok
            alert("Berhasil membeli " + namaMenu)
        } else {
            alert("Stok habis!")
        }

    })

})

const wishlistButtons = document.querySelectorAll(".btn-wishlist")
const wishlistCount = document.getElementById("wishlistCount")
const wishlistItems = document.getElementById("wishlistItems")

function updateWishlistCount() {
    const data = JSON.parse(sessionStorage.getItem("wishlist")) || []
    wishlistCount.innerText = data.length
}

function renderWishlist() {
    wishlistItems.innerHTML = ""
    const data = JSON.parse(sessionStorage.getItem("wishlist")) || []

    data.forEach(item => {
        const li = document.createElement("li")
        li.classList.add("list-group-item")
        li.innerText = item
        wishlistItems.appendChild(li)
    })
}

wishlistButtons.forEach(button => {

    button.addEventListener("click", () => {

        const card = button.closest(".card")
        const nama = card.querySelector(".card-title").innerText

        let data = JSON.parse(sessionStorage.getItem("wishlist")) || []
        data.push(nama)

        sessionStorage.setItem("wishlist", JSON.stringify(data))

        updateWishlistCount()
        alert(nama + " ditambahkan ke wishlist")

    })

})

document.getElementById("btnWishlist").addEventListener("click", renderWishlist)

updateWishlistCount()

let nomor = 1
const form = document.getElementById("menuForm")
const tabel = document.getElementById("dataMenu")

form.addEventListener("submit", function (e) {

    e.preventDefault()

    const namaMenu = document.getElementById("namaMenu").value
    const kategori = document.getElementById("kategori").value
    const stok = document.getElementById("stok").value
    const harga = document.getElementById("harga").value

    if (namaMenu === "" || kategori === "" || stok === "" || harga === "") {
        alert("Semua data harus diisi!")
        return
    }

    if (stok <= 0) {
        alert("Stok harus lebih dari 0")
        return
    }

    const tr = document.createElement("tr")

    const tdNo = document.createElement("td")
    tdNo.innerText = nomor

    const tdNama = document.createElement("td")
    tdNama.innerText = namaMenu

    const tdKategori = document.createElement("td")
    tdKategori.innerText = kategori

    const tdStok = document.createElement("td")
    tdStok.innerText = stok

    const tdHarga = document.createElement("td")
    tdHarga.innerText = harga

    tr.appendChild(tdNo)
    tr.appendChild(tdNama)
    tr.appendChild(tdKategori)
    tr.appendChild(tdStok)
    tr.appendChild(tdHarga)

    tabel.appendChild(tr)

    nomor++
    form.reset()

})