dir_name="${PWD##*/}"

git init

git add .

git commit -m "first commit"

git branch -M main

gh repo create $dir_name --private

git remote add origin https://github.com/livebrosites/$dir_name.git

git push -u origin main