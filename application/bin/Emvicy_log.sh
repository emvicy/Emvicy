#!/bin/bash

sHere=$(dirname "$(realpath "$0")");
sLogDir=`realpath "$sHere/../../log"`;

xGrep=`which grep`;
xAwk=`which awk`;
xSort=`which sort`;
xSed=`which sed`;

#---------------------------------------

sLogId="${1//[^a-zA-Z0-9]/}";
bNewline=$2;

# LogId missing
if [ -z "$sLogId" ]; then
  exit;
fi

cd "$sLogDir";

if [ -z "$sLogId" ]; then
  exit;
fi;

if [ -z "$bNewline" ]; then
    #/usr/bin/grep 20261222 *.log | /usr/bin/awk '{ print $0 | "/usr/bin/sort -nk9"}' | /usr/bin/sed $'s/:/\\n/'
    $xGrep $sLogId *.log | $xAwk -v xSort="$xSort" '{ print $0 | sprintf("%s -nk9", xSort)}' | $xSed $'s/:/\\n/';
  else
    #/usr/bin/grep 20261222 *.log | /usr/bin/awk '{ print $0 | "/usr/bin/sort -nk9"}' | /usr/bin/sed $'s/:/\\n/' | /usr/bin/sed -E 's/\\n/\n/g'
    $xGrep $sLogId *.log | $xAwk -v xSort="$xSort" '{ print $0 | sprintf("%s -nk9", xSort)}' | $xSed $'s/:/\\n/' | $xSed -E 's/\\n/\n/g';
fi;
