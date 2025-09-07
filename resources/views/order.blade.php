<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Menu - PizzaBurg</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8fafc;
            text-align: center;
            padding: 50px;
        }
        h2 {
            color: #e63946;
        }
        .menu-btn {
            display: block;
            width: 200px;
            margin: 20px auto;
            padding: 15px;
            background: #e63946;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            text-decoration: none;
            cursor: pointer;
            transition: background 0.2s;
        }
        .menu-btn:hover {
            background: #d62828;
        }
        /* Modal styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 100;
            left: 0; top: 0;
            width: 100%; height: 100%;
            overflow: auto;
            background: rgba(0,0,0,0.4);
        }
        .modal-content {
            background: #fff;
            margin: 10% auto;
            padding: 30px;
            border-radius: 10px;
            width: 300px;
            text-align: left;
        }
        .close {
            color: #e63946;
            float: right;
            font-size: 24px;
            font-weight: bold;
            cursor: pointer;
        }
        .order-btn {
            background: #457b9d;
            color: white;
            padding: 8px 16px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            margin-top: 10px;
        }
        .order-btn:hover {
            background: #1d3557;
        }
    </style>
</head>
<body>
    <h2>Select Your Menu</h2>
    <button class="menu-btn" onclick="openModal('setMenu')">Set Menu</button>
    <button class="menu-btn" onclick="openModal('pizza')">Pizza</button>
    <button class="menu-btn" onclick="openModal('burger')">Burger</button>
    <button class="menu-btn" onclick="openModal('drinks')">Drinks</button>

    <!-- Modal Template -->
    <div id="modal-setMenu" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('setMenu')">&times;</span>
            <h3>Order Set Menu</h3>
            <form>
                <label>Quantity:</label>
                <input type="number" min="1" value="1" required><br><br>
                <label>Special Request:</label>
                <input type="text" placeholder="Any request?"><br><br>
                <button type="submit" class="order-btn">Place Order</button>
            </form>
        </div>
    </div>
    <div id="modal-pizza" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('pizza')">&times;</span>
            <h3>Order Pizza</h3>
            <form>
                <label>Type:</label>
                <select>
                    <option>Margherita</option>
                    <option>Pepperoni</option>
                    <option>Veggie</option>
                </select><br><br>
                <label>Quantity:</label>
                <input type="number" min="1" value="1" required><br><br>
                <button type="submit" class="order-btn">Place Order</button>
            </form>
        </div>
    </div>
    <div id="modal-burger" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('burger')">&times;</span>
            <h3>Order Burger</h3>
            <form>
                <label>Type:</label>
                <select>
                    <option>Beef Burger</option>
                    <option>Chicken Burger</option>
                    <option>Veggie Burger</option>
                </select><br><br>
                <label>Quantity:</label>
                <input type="number" min="1" value="1" required><br><br>
                <button type="submit" class="order-btn">Place Order</button>
            </form>
        </div>
    </div>
    <div id="modal-drinks" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('drinks')">&times;</span>
            <h3>Order Drinks</h3>
            <form>
                <label>Type:</label>
                <select>
                    <option>Coke</option>
                    <option>Sprite</option>
                    <option>Water</option>
                </select><br><br>
                <label>Quantity:</label>
                <input type="number" min="1" value="1" required><br><br>
                <button type="submit" class="order-btn">Place Order</button>
            </form>
        </div>
    </div>
    <script>
        function openModal(type) {
            document.getElementById('modal-' + type).style.display = 'block';
        }
        function closeModal(type) {
            document.getElementById('modal-' + type).style.display = 'none';
        }
        // Optional: Close modal when clicking outside
        window.onclick = function(event) {
            ['setMenu','pizza','burger','drinks'].forEach(function(type){
                var modal = document.getElementById('modal-' + type);
                if (event.target == modal) {
                    modal.style.display = "none";
                }
            });
        }
    </script>
</body>
</html>