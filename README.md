# نظام إدارة مستودعات مع تتبع متواصل للبضائع
==========================

### Overview & Project Purpose

نظام إدارة مستودعات مع تتبع متواصل للبضائع هو تطبيق إلكتروني يهدف إلى تسهيل إدارة المستودعات وتتبع البضائع في الوقت الحقيقي. يسمح المستخدمين بتسجيل الدخول والوصول إلى معلومات المستودعات والبضائع في الوقت الحقيقي.

### Project Structure Mapping


.
├── docker-compose.yml
├── .env
├── app
│   ├── __init__.py
│   ├── models
│   │   ├── __init__.py
│   │   ├── db.py
│   │   ├── product.py
│   │   └── warehouse.py
│   ├── routes
│   │   ├── __init__.py
│   │   ├── product_routes.py
│   │   └── warehouse_routes.py
│   ├── schemas
│   │   ├── __init__.py
│   │   ├── product_schema.py
│   │   └── warehouse_schema.py
│   ├── services
│   │   ├── __init__.py
│   │   ├── product_service.py
│   │   └── warehouse_service.py
│   ├── utils
│   │   ├── __init__.py
│   │   └── db_utils.py
│   └── main.py
├── requirements.txt
└── README.md


### Step-by-Step Instructions on Running the Environment using Docker-Compose Up

1. **Install Docker and Docker-Compose**: تأكد من أنك قمت بتثبيت Docker و Docker-Compose على جهازك.
2. **تثبيت الحزم المطلوبة**: استخدم الأمر التالي لتنزيل الحزم المطلوبة:
   bash
pip install -r requirements.txt

3. **تكوين البيئة**: تأكد من أنك قمت بتكوين البيئة في الملف `.env`:
   bash
DB_HOST=localhost
DB_USER=your_username
DB_PASSWORD=your_password
DB_NAME=your_database

4. **تشغيل البيئة باستخدام Docker-Compose**: استخدم الأمر التالي لتشغيل البيئة باستخدام Docker-Compose:
   bash
docker-compose up

5. **تأكد من تشغيل التطبيق**: تأكد من أن التطبيق قام بتشغيل بنجاح وتحقق من وجود رسائل خطأ في لوحة التحكم.

### Listing of Modules, Tables, and Roles

#### Modules:

* **مستودعات**: يتيح للمستخدمين إدارة المستودعات وتسجيل الدخول إلى معلومات المستودعات.
* **بضائع**: يتيح للمستخدمين إدارة البضائع وتسجيل الدخول إلى معلومات البضائع.

#### Tables:

* **مستودعات**:
 + `id` (الرقم التعريفي)
 + `name` (اسم المستودع)
 + `address` (عنوان المستودع)
* **بضائع**:
 + `id` (الرقم التعريفي)
 + `name` (اسم البضاعة)
 + `description` (وصف البضاعة)
 + `warehouse_id` (رقم التعريف للمستودع)

#### Roles:

* **مدير مستودعات**: يتيح للمدير إدارة المستودعات وتسجيل الدخول إلى معلومات المستودعات.
* **مدير بضائع**: يتيح للمدير إدارة البضائع وتسجيل الدخول إلى معلومات البضائع.

### Contact Developer Details

* **اسم المطور**: [اسمك]
* **بريد الإلكتروني**: [بريدك الإلكتروني]
* **رقم الهاتف**: [رقم هاتفك]
* **لينك لبروفايل المطور**: [لينك لبروفايلك]

---

## 📧 للتواصل (Contact)
almednyakrm@gmail.com
